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

namespace Vivace\AdminBundle\Tests\App\Admin;

use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Route\RouteCollectionInterface;
use Vivace\AdminBundle\Tests\App\Controller\InvokableController;

/**
 * @phpstan-extends AbstractAdmin<object>
 */
final class AdminAsParameterAdmin extends AbstractAdmin
{
    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'tests/app/admin-as-parameter';
    }

    protected function generateBaseRouteName(bool $isChildAdmin = false): string
    {
        return 'admin_admin_as_parameter';
    }

    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection->add('test', null, [
            '_controller' => 'Vivace\AdminBundle\Tests\App\Controller\AdminAsParameterController::test',
        ]);

        $collection->add('invokable', null, [
            '_controller' => InvokableController::class,
        ]);
    }
}
