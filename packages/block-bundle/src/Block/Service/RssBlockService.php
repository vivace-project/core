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

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Regex;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Form\Mapper\FormMapper;
use Vivace\BlockBundle\Meta\Metadata;
use Vivace\BlockBundle\Meta\MetadataInterface;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\Form\Type\ImmutableArrayType;
use Vivace\Form\Validator\ErrorElement;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */
final class RssBlockService extends AbstractBlockService implements EditableBlockService
{
    /**
     * Only plain http(s) URLs are fetched. Any other stream wrapper (local paths, file://, php://, ...)
     * would let the url setting read local files or other resources of the server.
     */
    private const URL_PATTERN = '#^https?://[^/?\#\s]+#i';

    public function configureSettings(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'url' => false,
            'title' => null,
            'translation_domain' => null,
            'icon' => 'fa fa-rss-square',
            'class' => null,
            'template' => '@VivaceBlock/Block/block_core_rss.html.twig',
        ]);
    }

    public function configureCreateForm(FormMapper $form, BlockInterface $block): void
    {
        $this->configureEditForm($form, $block);
    }

    public function configureEditForm(FormMapper $form, BlockInterface $block): void
    {
        $form->add('settings', ImmutableArrayType::class, [
            'keys' => [
                ['url', UrlType::class, [
                    'required' => false,
                    'default_protocol' => 'https',
                    'label' => 'form.label_url',
                    'translation_domain' => 'VivaceBlockBundle',
                ]],
                ['title', TextType::class, [
                    'label' => 'form.label_title',
                    'translation_domain' => 'VivaceBlockBundle',
                    'required' => false,
                ]],
                ['translation_domain', TextType::class, [
                    'label' => 'form.label_translation_domain',
                    'translation_domain' => 'VivaceBlockBundle',
                    'required' => false,
                ]],
                ['icon', TextType::class, [
                    'label' => 'form.label_icon',
                    'translation_domain' => 'VivaceBlockBundle',
                    'required' => false,
                ]],
                ['class', TextType::class, [
                    'label' => 'form.label_class',
                    'translation_domain' => 'VivaceBlockBundle',
                    'required' => false,
                ]],
            ],
            'translation_domain' => 'VivaceBlockBundle',
        ]);
    }

    public function validate(ErrorElement $errorElement, BlockInterface $block): void
    {
        $errorElement
            ->with('settings[url]')
                ->addConstraint(new NotNull())
                ->addConstraint(new NotBlank())
                ->addConstraint(new Regex(pattern: self::URL_PATTERN, message: 'vivace.block.rss.invalid_url'))
            ->end()
            ->with('settings[title]')
                ->addConstraint(new NotNull())
                ->addConstraint(new NotBlank())
                ->addConstraint(new Length(max: 50))
            ->end();
    }

    public function execute(BlockContextInterface $blockContext, ?Response $response = null): Response
    {
        // merge settings
        $settings = $blockContext->getSettings();

        $feeds = false;
        if (\is_string($settings['url']) && 1 === preg_match(self::URL_PATTERN, $settings['url'])) {
            $options = [
                'http' => [
                    'user_agent' => 'Vivace/RSS Reader',
                    'timeout' => 2,
                ],
            ];

            // retrieve contents with a specific stream context to avoid php errors
            $content = @file_get_contents($settings['url'], false, stream_context_create($options));

            if (false !== $content && '' !== $content) {
                // generate a simple xml element
                try {
                    $feeds = @new \SimpleXMLElement($content);
                    $feeds = $feeds->channel->item;
                } catch (\Exception) {
                    // silently fail error
                }
            }
        }

        $template = $blockContext->getTemplate();

        return $this->renderResponse($template, [
            'feeds' => $feeds,
            'block' => $blockContext->getBlock(),
            'settings' => $settings,
        ], $response);
    }

    public function getMetadata(): MetadataInterface
    {
        return new Metadata('vivace.block.service.rss', null, null, 'VivaceBlockBundle', [
            'class' => 'fa fa-rss-square',
        ]);
    }
}
