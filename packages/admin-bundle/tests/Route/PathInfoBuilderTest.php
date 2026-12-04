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
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Model\AuditManagerInterface;
use Vivace\AdminBundle\Route\PathInfoBuilder;
use Vivace\AdminBundle\Route\RouteCollection;

final class PathInfoBuilderTest extends TestCase
{
    public function testBuild(): void
    {
        $audit = $this->createMock(AuditManagerInterface::class);
        $audit->expects(static::once())->method('hasReader')->willReturn(true);

        $admin = $this->createMock(AdminInterface::class);
        $admin->expects(static::once())->method('getChildren')->willReturn([]);
        $admin->expects(static::once())->method('isAclEnabled')->willReturn(true);

        $routeCollection = new RouteCollection('base.Code.Route', 'baseRouteName', 'baseRoutePattern', 'baseControllerName');

        $pathBuilder = new PathInfoBuilder($audit);

        $pathBuilder->build($admin, $routeCollection);

        static::assertCount(11, $routeCollection->getElements());
    }
}
