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

namespace Vivace\AdminBundle\Tests\Route;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\Route\RoutesCache;
use Vivace\AdminBundle\Route\RoutesCacheWarmUp;

final class RoutesCacheWarmUpTest extends TestCase
{
    private RoutesCacheWarmUp $routesCacheWarmUp;

    protected function setUp(): void
    {
        $pool = new Pool(new Container());

        $this->routesCacheWarmUp = new RoutesCacheWarmUp(new RoutesCache('test', false), $pool);
    }

    public function testIsOptional(): void
    {
        static::assertTrue($this->routesCacheWarmUp->isOptional());
    }
}
