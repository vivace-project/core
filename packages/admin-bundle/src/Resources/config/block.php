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

use Vivace\AdminBundle\Block\AdminListBlockService;
use Vivace\AdminBundle\Block\AdminPreviewBlockService;
use Vivace\AdminBundle\Block\AdminSearchBlockService;
use Vivace\AdminBundle\Block\AdminStatsBlockService;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.block.admin_list', AdminListBlockService::class)
            ->public()
            ->tag('vivace.block')
            ->args([
                service('twig'),
                service('vivace.admin.pool'),
                service('vivace.admin.global_template_registry'),
            ])

        ->set('vivace.admin.block.search_result', AdminSearchBlockService::class)
            ->public()
            ->tag('vivace.block')
            ->args([
                service('twig'),
                service('vivace.admin.pool'),
                service('vivace.admin.search.handler'),
                service('vivace.admin.global_template_registry'),
                param('vivace.admin.configuration.global_search.empty_boxes'),
                param('vivace.admin.configuration.global_search.admin_route'),
            ])

        ->set('vivace.admin.block.stats', AdminStatsBlockService::class)
            ->public()
            ->tag('vivace.block')
            ->args([
                service('twig'),
                service('vivace.admin.pool'),
            ])

        ->set('vivace.admin.block.admin_preview', AdminPreviewBlockService::class)
            ->public()
            ->tag('vivace.block')
            ->args([
                service('twig'),
                service('vivace.admin.pool'),
            ]);
};
