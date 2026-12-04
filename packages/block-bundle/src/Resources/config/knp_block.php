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

use Vivace\BlockBundle\Block\Service\MenuBlockService;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set('vivace.block.service.menu', MenuBlockService::class)
        ->tag('vivace.block')
        ->args([
            service('twig'),
            service('knp_menu.menu_provider'),
            service('vivace.block.menu.registry'),
        ]);
};
