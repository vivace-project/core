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

namespace Vivace\BlockBundle\Tests\Templating\Helper;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Vivace\BlockBundle\Block\BlockContext;
use Vivace\BlockBundle\Block\BlockContextManagerInterface;
use Vivace\BlockBundle\Block\BlockRendererInterface;
use Vivace\BlockBundle\Event\BlockEvent;
use Vivace\BlockBundle\Model\Block;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\BlockBundle\Templating\Helper\BlockHelper;

final class BlockHelperTest extends TestCase
{
    public function testRenderEventWithNoListener(): void
    {
        $blockRenderer = static::createStub(BlockRendererInterface::class);
        $blockContextManager = static::createStub(BlockContextManagerInterface::class);
        $eventDispatcher = $this->createMock(EventDispatcherInterface::class);
        $eventDispatcher->expects(static::once())->method('dispatch')->willReturnCallback(static fn (BlockEvent $event): BlockEvent => $event);

        $helper = new BlockHelper($blockRenderer, $blockContextManager, $eventDispatcher);

        static::assertSame('', $helper->renderEvent('my.event'));
    }

    public function testRenderEventWithListeners(): void
    {
        $blockRenderer = $this->createMock(BlockRendererInterface::class);
        $blockRenderer->expects(static::once())->method('render')->willReturn(new Response('<span>test</span>'));

        $blockContextManager = $this->createMock(BlockContextManagerInterface::class);
        $blockContextManager->expects(static::once())->method('get')->willReturnCallback(
            static fn (BlockInterface $block): BlockContext => new BlockContext($block, $block->getSettings())
        );

        $eventDispatcher = $this->createMock(EventDispatcherInterface::class);
        $eventDispatcher->expects(static::once())->method('dispatch')->willReturnCallback(static function (BlockEvent $event): BlockEvent {
            $block = new Block();
            $block->setId(1);
            $block->setType('test');

            $event->addBlock($block);

            return $event;
        });

        $helper = new BlockHelper($blockRenderer, $blockContextManager, $eventDispatcher);

        static::assertSame('<span>test</span>', $helper->renderEvent('my.event'));
    }
}
