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
use Symfony\Contracts\Service\ResetInterface;
use Vivace\BlockBundle\Templating\Helper\BlockHelper;

final class BlockHelperResetTest extends KernelTestCase
{
    protected function tearDown(): void
    {
        parent::tearDown();
        restore_exception_handler();
    }

    public function testTracesAreClearedWhenServicesAreReset(): void
    {
        $container = static::getContainer();

        $helper = $container->get('vivace.block.templating.helper');
        static::assertInstanceOf(BlockHelper::class, $helper);

        $helper->render(['type' => 'vivace.block.service.text'], ['content' => 'foo']);
        $helper->renderEvent('test.event');
        static::assertCount(2, $helper->getTraces());

        // a worker runtime (FrankenPHP, RoadRunner, ...) resets services between two requests
        $resetter = $container->get('services_resetter');
        static::assertInstanceOf(ResetInterface::class, $resetter);
        $resetter->reset();

        static::assertSame(['_events' => []], $helper->getTraces());
    }
}
