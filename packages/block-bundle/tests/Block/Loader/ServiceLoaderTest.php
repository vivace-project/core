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

namespace Vivace\BlockBundle\Tests\Block;

use PHPUnit\Framework\TestCase;
use Vivace\BlockBundle\Block\Loader\ServiceLoader;
use Vivace\BlockBundle\Model\BlockInterface;

final class ServiceLoaderTest extends TestCase
{
    public function testBlockNotFoundException(): void
    {
        $this->expectException(\RuntimeException::class);

        $loader = new ServiceLoader(['bar']);
        $loader->load(['type' => 'foo']);
    }

    public function testLoader(): void
    {
        $loader = new ServiceLoader(['foo.bar']);

        $definition = [
            'type' => 'foo.bar',
            'settings' => ['option2' => 23],
        ];

        static::assertTrue($loader->support($definition));

        static::assertInstanceOf(BlockInterface::class, $loader->load($definition));
    }
}
