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

namespace Vivace\AdminBundle\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
use Vivace\AdminBundle\Form\Type\AdminType;
use Vivace\Form\Type\CollectionType;

/**
 * The form of an embedded admin collection only shows the "add" button with the create permission and
 * the "delete" checkbox with the delete permission of the embedded admin. The ResizeFormListener works
 * on the submitted data though: it removes every row that has a "_delete" key or is missing, and adds a
 * row for every new key. This checks the same permissions on the submitted data.
 */
final class CollectionTypeExtension extends AbstractTypeExtension
{
    /**
     * @param array<string, mixed> $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (true !== $options['modifiable'] || !\is_string($options['type']) || !is_a($options['type'], AdminType::class, true)) {
            return;
        }

        $typeOptions = $options['type_options'];
        $fieldDescription = \is_array($typeOptions) ? ($typeOptions['vivace_field_description'] ?? null) : null;
        if (!$fieldDescription instanceof FieldDescriptionInterface || !$fieldDescription->hasAssociationAdmin()) {
            return;
        }

        // Has to run before the ResizeFormListener (priority 0), which removes and adds the rows.
        $builder->addEventListener(FormEvents::PRE_SUBMIT, static function (FormEvent $event) use ($fieldDescription): void {
            self::checkAccess($event->getForm(), $event->getData(), $fieldDescription->getAssociationAdmin());
        }, 1);
    }

    public static function getExtendedTypes(): iterable
    {
        return [CollectionType::class];
    }

    /**
     * @param AdminInterface<object> $admin
     */
    private static function checkAccess(FormInterface $form, mixed $data, AdminInterface $admin): void
    {
        if (null === $data || '' === $data) {
            $data = [];
        } elseif ($data instanceof \Traversable) {
            $data = iterator_to_array($data);
        } elseif (!\is_array($data)) {
            // Invalid data, the ResizeFormListener throws an exception for it.
            return;
        }

        foreach ($form as $name => $child) {
            $object = $child->getData();
            if (!\is_object($object)) {
                continue;
            }

            if (!self::isRemoved($data, $name) || $admin->hasAccess('delete', $object)) {
                continue;
            }

            throw new AccessDeniedException(\sprintf(
                'Access Denied to delete an element of the collection "%s".',
                $form->getName()
            ));
        }

        foreach ($data as $name => $row) {
            if ($form->has((string) $name) || self::hasDeleteFlag($row) || $admin->hasAccess('create')) {
                continue;
            }

            throw new AccessDeniedException(\sprintf(
                'Access Denied to add an element to the collection "%s".',
                $form->getName()
            ));
        }
    }

    /**
     * @param array<array-key, mixed> $data
     */
    private static function isRemoved(array $data, string|int $name): bool
    {
        return !\array_key_exists($name, $data) || self::hasDeleteFlag($data[$name]);
    }

    /**
     * Same check as in the ResizeFormListener.
     */
    private static function hasDeleteFlag(mixed $row): bool
    {
        return \is_array($row) && isset($row['_delete']);
    }
}
