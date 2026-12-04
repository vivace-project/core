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

namespace Vivace\AdminBundle\Tests\App\Admin\Extension;

use Vivace\AdminBundle\Admin\AbstractAdminExtension;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Route\RouteCollectionInterface;
use Vivace\AdminBundle\Tests\App\Action\BrowseAction;

/**
 * @phpstan-extends AbstractAdminExtension<object>
 */
final class CustomAdminExtension extends AbstractAdminExtension
{
    public function configureRoutes(AdminInterface $admin, RouteCollectionInterface $collection): void
    {
        $collection->add('browse', 'browse', [
            '_controller' => BrowseAction::class,
        ]);
    }
}
