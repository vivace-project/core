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

namespace Vivace\BlockBundle\Tests\Exception\Renderer;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Vivace\BlockBundle\Exception\Renderer\InlineRenderer;
use Vivace\BlockBundle\Model\Block;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\BlockBundle\Twig\GlobalVariables;

/**
 * @author Olivier Paradis <paradis.olivier@gmail.com>
 */
final class InlineRendererTest extends TestCase
{
    public function testRender(): void
    {
        $template = 'test-template';

        $exception = static::createStub(\Exception::class);
        $block = static::createStub(BlockInterface::class);

        $twig = $this->createMock(Environment::class);
        $twig->expects(static::once())
            ->method('render')
            ->with(
                static::equalTo($template),
                static::equalTo([
                    'exception' => $exception,
                    'block' => $block,
                    'debug' => true,
                ])
            )
            ->willReturn('html');

        $renderer = new InlineRenderer($twig, $template);

        $response = $renderer->render($exception, $block);

        static::assertInstanceOf(Response::class, $response, 'Should return a Response');
        static::assertSame('html', $response->getContent(), 'Should contain the templating html result');
    }

    public function testExceptionMessageIsShownInDebugMode(): void
    {
        $html = $this->renderDefaultTemplate(true);

        static::assertStringContainsString('SQLSTATE[42S02]: table secret_table not found', $html);
    }

    public function testExceptionMessageIsHiddenWithoutDebugMode(): void
    {
        $html = $this->renderDefaultTemplate(false);

        static::assertStringNotContainsString('secret_table', $html);
        static::assertStringContainsString('cms-block-exception', $html);
    }

    private function renderDefaultTemplate(bool $debug): string
    {
        $loader = new FilesystemLoader();
        $loader->addPath(\dirname(__DIR__, 3).'/src/Resources/views', 'VivaceBlock');

        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addGlobal('vivace_block', new GlobalVariables([
            'block_base' => '@VivaceBlock/Block/block_base.html.twig',
        ]));

        $block = new Block();
        $block->setId(1);
        $block->setName('Some block');

        $renderer = new InlineRenderer($twig, '@VivaceBlock/Block/block_exception.html.twig', $debug);

        return (string) $renderer->render(new \RuntimeException('SQLSTATE[42S02]: table secret_table not found'), $block)->getContent();
    }
}
