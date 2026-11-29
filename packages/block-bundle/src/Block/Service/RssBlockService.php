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
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Twig\Environment;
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

    /**
     * @param int                      $maxFeedSize      Maximum size of a feed in bytes, bigger feeds are ignored
     * @param float                    $maxFetchDuration Maximum time in seconds to download a feed, slower feeds are ignored
     * @param HttpClientInterface|null $httpClient       Client to download the feed with, a new one is created if none is given
     */
    public function __construct(
        Environment $twig,
        private int $maxFeedSize = 2 * 1024 * 1024,
        private float $maxFetchDuration = 5.0,
        private ?HttpClientInterface $httpClient = null,
    ) {
        parent::__construct($twig);
    }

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
            $content = $this->fetch($settings['url']);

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

    /**
     * Downloads the feed, but gives up if it is too big or takes too long.
     *
     * "max_duration" limits the whole request, including the connection, redirects and response headers,
     * and the size is checked while the body arrives, so the download stops as soon as it is too big.
     */
    private function fetch(string $url): string|false
    {
        $this->httpClient ??= HttpClient::create();

        try {
            $response = $this->httpClient->request('GET', $url, [
                'headers' => ['User-Agent' => 'Vivace/RSS Reader'],
                'timeout' => 2,
                'max_duration' => $this->maxFetchDuration,
                'max_redirects' => 5,
                'buffer' => false,
            ]);

            // a response with a 3xx, 4xx or 5xx status code throws while it is streamed
            $content = '';
            foreach ($this->httpClient->stream($response) as $chunk) {
                $content .= $chunk->getContent();

                if (\strlen($content) > $this->maxFeedSize) {
                    $response->cancel();

                    return false;
                }
            }
        } catch (ExceptionInterface) {
            return false;
        }

        return $content;
    }
}
