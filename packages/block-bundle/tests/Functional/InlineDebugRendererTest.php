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

namespace Vivace\BlockBundle\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Vivace\BlockBundle\Exception\Renderer\InlineDebugRenderer;
use Vivace\BlockBundle\Model\Block;

final class InlineDebugRendererTest extends KernelTestCase
{
    protected function tearDown(): void
    {
        parent::tearDown();
        restore_exception_handler();
    }

    public function testRendersExceptionDetailsInDebugMode(): void
    {
        static::bootKernel(['debug' => true]);

        $renderer = static::getContainer()->get('vivace.block.exception.renderer.inline_debug');
        static::assertInstanceOf(InlineDebugRenderer::class, $renderer);

        $block = new Block();
        $block->setId(1);

        $html = (string) $renderer->render(new \LogicException('Something <went> wrong'), $block)->getContent();

        static::assertStringContainsString('LogicException', $html);
        static::assertStringContainsString('Something &lt;went&gt; wrong', $html);
    }
}
