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

namespace Vivace\BlockBundle\Block\Service;

use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Form\Mapper\FormMapper;
use Vivace\BlockBundle\Form\Type\ContainerTemplateType;
use Vivace\BlockBundle\Meta\Metadata;
use Vivace\BlockBundle\Meta\MetadataInterface;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\Form\Type\CollectionType;
use Vivace\Form\Type\ImmutableArrayType;
use Vivace\Form\Validator\ErrorElement;

/**
 * Render children pages.
 *
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */
final class ContainerBlockService extends AbstractBlockService implements EditableBlockService
{
    public function configureCreateForm(FormMapper $form, BlockInterface $block): void
    {
        $this->configureEditForm($form, $block);
    }

    public function configureEditForm(FormMapper $form, BlockInterface $block): void
    {
        $form->add('settings', ImmutableArrayType::class, [
            'keys' => [
                ['code', TextType::class, [
                    'required' => false,
                    'label' => 'form.label_code',
                    'translation_domain' => 'VivaceBlockBundle',
                ]],
                ['layout', TextareaType::class, [
                    'label' => 'form.label_layout',
                    'translation_domain' => 'VivaceBlockBundle',
                ]],
                ['class', TextType::class, [
                    'required' => false,
                    'label' => 'form.label_class',
                    'translation_domain' => 'VivaceBlockBundle',
                ]],
                ['template', ContainerTemplateType::class, [
                    'label' => 'form.label_template',
                    'translation_domain' => 'VivaceBlockBundle',
                ]],
            ],
            'translation_domain' => 'VivaceBlockBundle',
        ]);

        $form->add('children', CollectionType::class);
    }

    public function execute(BlockContextInterface $blockContext, ?Response $response = null): Response
    {
        $template = $blockContext->getTemplate();

        return $this->renderResponse($template, [
            'block' => $blockContext->getBlock(),
            'decorator' => $this->getDecorator($blockContext->getSetting('layout')),
            'settings' => $blockContext->getSettings(),
        ], $response);
    }

    public function validate(ErrorElement $errorElement, BlockInterface $block): void
    {
    }

    public function configureSettings(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'code' => '',
            'layout' => '{{ CONTENT }}',
            'class' => '',
            'template' => '@VivaceBlock/Block/block_container.html.twig',
        ]);
    }

    public function getMetadata(): MetadataInterface
    {
        return new Metadata('vivace.block.service.container', null, null, 'VivaceBlockBundle', [
            'class' => 'fa fa-square-o',
        ]);
    }

    /**
     * Returns a decorator object/array from the container layout setting.
     *
     * @return array{pre?: string, post?: string}
     */
    private function getDecorator(string $layout): array
    {
        $key = '{{ CONTENT }}';
        if (!str_contains($layout, $key)) {
            return [];
        }

        $segments = explode($key, $layout);
        $decorator = [
            'pre' => $segments[0] ?? '',
            'post' => $segments[1] ?? '',
        ];

        return $decorator;
    }
}
