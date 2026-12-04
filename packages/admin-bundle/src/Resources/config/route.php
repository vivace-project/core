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

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Vivace\AdminBundle\Route\DefaultRouteGenerator;
use Vivace\AdminBundle\Route\PathInfoBuilder;
use Vivace\AdminBundle\Route\RoutesCache;
use Vivace\AdminBundle\Route\RoutesCacheWarmUp;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.route.path_info', PathInfoBuilder::class)
            ->args([
                service('vivace.admin.audit.manager'),
            ])

        ->set('vivace.admin.route.default_generator', DefaultRouteGenerator::class)
            ->args([
                service('router'),
                service('vivace.admin.route.cache'),
            ])

        ->set('vivace.admin.route.cache', RoutesCache::class)
            ->args([
                param('kernel.cache_dir')->__toString().'/vivace/admin',
                param('kernel.debug'),
            ])

        ->set('vivace.admin.route.cache_warmup', RoutesCacheWarmUp::class)
            ->tag('kernel.cache_warmer')
            ->args([
                service('vivace.admin.route.cache'),
                service('vivace.admin.pool'),
            ]);
};
