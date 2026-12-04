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

namespace Vivace\BlockBundle\Tests\Profiler\DataCollector;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Vivace\BlockBundle\Profiler\DataCollector\BlockDataCollector;
use Vivace\BlockBundle\Templating\Helper\BlockHelper;

/**
 * @author Olivier Paradis <paradis.olivier@gmail.com>
 */
final class BlockDataCollectorTest extends TestCase
{
    public function testBlockDataCollector(): void
    {
        $blockHelper = static::createStub(BlockHelper::class);
        $objectForBlock = new \DateTime();

        $blockDataCollector = new BlockDataCollector($blockHelper, ['container']);

        $expectedEvents = ['event1' => '1', 'event2' => '2'];
        $expectedBlocks = [
            '_events' => ['event1' => '1', 'event2' => '2'],
            'test1' => ['type' => 'container'],
            'test2' => ['type' => 'another_type', 'datetime' => $objectForBlock],
        ];
        $expectedContainers = ['test1' => ['type' => 'container']];
        $expectedRealBlocks = ['test2' => ['type' => 'another_type', 'datetime' => $objectForBlock]];

        $blockHelper->method('getTraces')->willReturn([
            '_events' => ['event1' => '1', 'event2' => '2'],
            'test1' => ['type' => 'container'],
            'test2' => ['type' => 'another_type', 'datetime' => $objectForBlock],
        ]);

        $blockDataCollector->collect(new Request(), new Response());

        static::assertSame($expectedEvents, $blockDataCollector->getEvents());
        static::assertSame($expectedBlocks, $blockDataCollector->getBlocks());
        static::assertSame($expectedContainers, $blockDataCollector->getContainers());
        static::assertSame($expectedRealBlocks, $blockDataCollector->getRealBlocks());

        $blockDataCollector->reset();

        static::assertSame([], $blockDataCollector->getEvents());
        static::assertSame([], $blockDataCollector->getBlocks());
        static::assertSame([], $blockDataCollector->getContainers());
        static::assertSame([], $blockDataCollector->getRealBlocks());
    }
}
