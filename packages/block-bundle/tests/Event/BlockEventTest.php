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

namespace Vivace\BlockBundle\Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Vivace\BlockBundle\Event\BlockEvent;
use Vivace\BlockBundle\Model\BlockInterface;

final class BlockEventTest extends TestCase
{
    #[Group('legacy')]
    public function testBlockEvent(): void
    {
        $blockEvent = new BlockEvent();

        static::assertSame([], $blockEvent->getSettings());

        $blockEvent->addBlock(static::createStub(BlockInterface::class));

        static::assertCount(1, $blockEvent->getBlocks());

        $blockEvent->addBlock(static::createStub(BlockInterface::class));
        static::assertCount(2, $blockEvent->getBlocks());

        static::assertNull($blockEvent->getSetting('fake'));
        static::assertSame(1, $blockEvent->getSetting('fake', 1));
    }
}
