<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * ---------------------------------------------------------------
 *
 * Originally part of the Sonata Project package.
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */

namespace Vivace\AdminBundle\Form\Extension\Field\Type;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Exception\NoValueException;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */
final class FormTypeFieldExtension extends AbstractTypeExtension
{
    /**
     * @param array<string, string> $defaultClasses
     * @param array<string, mixed>  $options
     */
    public function __construct(
        private array $defaultClasses,
        private array $options,
    ) {
    }

    /**
     * @param array<string, mixed> $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $vivaceAdmin = [
            'name' => false,
            'admin' => false,
            'value' => null,
            'edit' => 'standard',
            'inline' => 'natural',
            'field_description' => null,
            'block_name' => false,
            'options' => $this->options,
        ];

        $builder->setAttribute('vivace_admin_enabled', false);

        if ($options['vivace_field_description'] instanceof FieldDescriptionInterface) {
            $fieldDescription = $options['vivace_field_description'];

            $vivaceAdmin['admin'] = $fieldDescription->getAdmin();
            $vivaceAdmin['field_description'] = $fieldDescription;
            $vivaceAdmin['name'] = $fieldDescription->getName();
            $vivaceAdmin['edit'] = $fieldDescription->getOption('edit', 'standard');
            $vivaceAdmin['inline'] = $fieldDescription->getOption('inline', 'natural');
            $vivaceAdmin['block_name'] = $fieldDescription->getOption('block_name', false);
            $vivaceAdmin['class'] = $this->getClass($builder);

            $builder->setAttribute('vivace_admin_enabled', true);
        }

        $builder->setAttribute('vivace_admin', $vivaceAdmin);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $vivaceAdmin = $form->getConfig()->getAttribute('vivace_admin');

        /*
         * We have a child, so we need to upgrade block prefix
         */
        if (
            null !== $view->parent
            && true === $view->parent->vars['vivace_admin_enabled']
            && \is_array($vivaceAdmin)
            && false === $vivaceAdmin['admin']
        ) {
            $blockPrefixes = $view->vars['block_prefixes'] ?? [];
            \assert(\is_array($blockPrefixes));

            $adminCode = $view->parent->vars['vivace_admin_code'] ?? '';
            \assert(\is_string($adminCode));

            $baseName = str_replace('.', '_', $adminCode);

            $baseType = $blockPrefixes[\count($blockPrefixes) - 2];
            $lastBlockPrefix = end($blockPrefixes);
            \assert(\is_string($lastBlockPrefix));

            $blockSuffix = preg_replace('#^_([a-z0-9]{14})_(.++)$#', '$2', $lastBlockPrefix);
            \assert(\is_string($blockSuffix));

            $blockPrefixes[] = \sprintf('%s_%s', $baseName, $baseType);
            $blockPrefixes[] = \sprintf('%s_%s_%s_%s', $baseName, $baseType, $view->parent->vars['name'], $view->vars['name']);
            $blockPrefixes[] = \sprintf('%s_%s_%s_%s', $baseName, $baseType, $view->parent->vars['name'], $blockSuffix);

            $view->vars['block_prefixes'] = array_unique($blockPrefixes);
            $view->vars['vivace_admin_enabled'] = true;
            $view->vars['vivace_admin'] = [
                'admin' => false,
                'field_description' => false,
                'name' => false,
                'edit' => 'standard',
                'inline' => 'natural',
                'block_name' => false,
                'class' => false,
                'options' => $this->options,
            ];
            $view->vars['vivace_admin_code'] = $adminCode;

            return;
        }

        // avoid to add extra information not required by non admin field
        if (\is_array($vivaceAdmin) && true === $form->getConfig()->getAttribute('vivace_admin_enabled', true)) {
            $vivaceAdmin['value'] = $form->getData();

            // add a new block types, so the Admin Form element can be tweaked based on the admin code
            $blockPrefixes = $view->vars['block_prefixes'] ?? [];
            \assert(\is_array($blockPrefixes));

            $admin = $vivaceAdmin['admin'];
            \assert($admin instanceof AdminInterface);

            $baseName = str_replace('.', '_', $admin->getCode());
            $baseType = $blockPrefixes[\count($blockPrefixes) - 2];
            $lastBlockPrefix = end($blockPrefixes);
            \assert(\is_string($lastBlockPrefix));

            $blockSuffix = preg_replace('#^_([a-z0-9]{14})_(.++)$#', '$2', $lastBlockPrefix);
            \assert(\is_string($blockSuffix));

            $blockPrefixes[] = \sprintf('%s_%s', $baseName, $baseType);
            $blockPrefixes[] = \sprintf('%s_%s_%s', $baseName, $vivaceAdmin['name'], $baseType);
            $blockPrefixes[] = \sprintf('%s_%s_%s_%s', $baseName, $vivaceAdmin['name'], $baseType, $blockSuffix);

            if (isset($vivaceAdmin['block_name']) && false !== $vivaceAdmin['block_name']) {
                $blockPrefixes[] = $vivaceAdmin['block_name'];
            }

            $view->vars['block_prefixes'] = array_unique($blockPrefixes);
            $view->vars['vivace_admin_enabled'] = true;
            $view->vars['vivace_admin'] = $vivaceAdmin;
            $view->vars['vivace_admin_code'] = $admin->getCode();
            $view->vars['vivace_admin_translation_domain'] = $admin->getTranslationDomain();

            $attr = $view->vars['attr'];

            if (!isset($attr['class']) && isset($vivaceAdmin['class'])) {
                $attr['class'] = $vivaceAdmin['class'];
            }

            $view->vars['attr'] = $attr;
        } else {
            $view->vars['vivace_admin_enabled'] = false;
        }

        $view->vars['vivace_admin'] = $vivaceAdmin;
    }

    /**
     * @return string[]
     *
     * @phpstan-return class-string<FormTypeInterface>[]
     */
    public static function getExtendedTypes(): iterable
    {
        return [FormType::class];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'vivace_admin' => null,
            'vivace_field_description' => null,

            // be compatible with mopa if not installed, avoid generating an exception for invalid option
            'label_render' => true,
        ]);
    }

    /**
     * NEXT_MAJOR: Remove this method.
     *
     * @deprecated since vivace-project/admin-bundle version 4.3 and will be removed in 5.0.
     *
     * return the value related to FieldDescription, if the associated object does no
     * exists => a temporary one is created.
     */
    public function getValueFromFieldDescription(?object $object, FieldDescriptionInterface $fieldDescription): mixed
    {
        @trigger_error(\sprintf(
            'The method "%s()" is deprecated since vivace-project/admin-bundle 4.3 and will be removed in 5.0.',
            __METHOD__
        ), \E_USER_DEPRECATED);

        $value = null;

        if (null === $object) {
            return null;
        }

        try {
            $value = $fieldDescription->getValue($object);
        } catch (NoValueException) {
            if ($fieldDescription->hasAssociationAdmin()) {
                $value = $fieldDescription->getAssociationAdmin()->getNewInstance();
            }
        }

        return $value;
    }

    private function getClass(FormBuilderInterface $formBuilder): string
    {
        foreach ($this->getTypes($formBuilder) as $type) {
            $name = $type::class;

            if (isset($this->defaultClasses[$name])) {
                return $this->defaultClasses[$name];
            }
        }

        return '';
    }

    /**
     * @return FormTypeInterface[]
     */
    private function getTypes(FormBuilderInterface $formBuilder): array
    {
        $types = [];

        for ($type = $formBuilder->getType(); null !== $type; $type = $type->getParent()) {
            array_unshift($types, $type->getInnerType());
        }

        return $types;
    }
}
