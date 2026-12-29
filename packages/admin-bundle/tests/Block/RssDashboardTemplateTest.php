<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Vivace\AdminBundle\Tests\Block;

use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Vivace\BlockBundle\Model\Block;
use Vivace\BlockBundle\Twig\GlobalVariables;

/**
 * The template of the RSS block for the dashboard renders the feed like the template of the block bundle: the
 * description as text, and a link only for an http(s) URL.
 */
final class RssDashboardTemplateTest extends TestCase
{
    private const FEED = <<<'XML'
        <?xml version="1.0" encoding="UTF-8"?>
        <rss version="2.0">
            <channel>
                <title>Fixture feed</title>
                <item>
                    <title>Item with markup</title>
                    <link>javascript:void(0)</link>
                    <description><![CDATA[<b class="feed-markup">Bold</b> text]]></description>
                </item>
                <item>
                    <title>Regular item</title>
                    <link>
                        https://example.org/item
                    </link>
                    <description>Plain description</description>
                </item>
            </channel>
        </rss>
        XML;

    public function testFeedContentIsNotRenderedAsHtml(): void
    {
        $html = $this->render();

        static::assertStringNotContainsString('<b class="feed-markup">', $html);
        static::assertStringContainsString('Bold text', $html);
        static::assertStringContainsString('Plain description', $html);
    }

    public function testOnlyHttpLinksAreRendered(): void
    {
        $html = $this->render();

        static::assertStringNotContainsString('javascript:', $html);
        static::assertStringContainsString('Item with markup', $html);
        static::assertStringContainsString('href="https://example.org/item"', $html);
        static::assertSame(1, substr_count($html, '<a '));
    }

    private function render(): string
    {
        $blockBundleViews = \dirname((string) (new \ReflectionClass(Block::class))->getFileName(), 2).'/Resources/views';

        $loader = new FilesystemLoader();
        $loader->addPath(\dirname(__DIR__, 2).'/src/Resources/views', 'VivaceAdmin');
        $loader->addPath($blockBundleViews, 'VivaceBlock');

        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addExtension(new TranslationExtension());
        $twig->addGlobal('vivace_block', new GlobalVariables([
            'block_base' => '@VivaceBlock/Block/block_base.html.twig',
        ]));

        $block = new Block();
        $block->setId(1);

        return $twig->render('@VivaceAdmin/Block/block_rss_dashboard.html.twig', [
            'feeds' => (new \SimpleXMLElement(self::FEED))->channel->item,
            'block' => $block,
            'settings' => [
                'title' => 'Feed',
                'translation_domain' => null,
                'icon' => null,
                'class' => null,
            ],
        ]);
    }
}
