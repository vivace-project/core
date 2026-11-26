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

use Vivace\BlockBundle\Block\BlockContextManager;
use Vivace\BlockBundle\Block\BlockLoaderChain;
use Vivace\BlockBundle\Block\BlockRenderer;
use Vivace\BlockBundle\Block\BlockServiceManager;
use Vivace\BlockBundle\Block\Loader\ServiceLoader;
use Vivace\BlockBundle\Menu\MenuRegistry;
use Vivace\BlockBundle\Templating\Helper\BlockHelper;
use Vivace\BlockBundle\Twig\Extension\BlockExtension;
use Vivace\BlockBundle\Twig\GlobalVariables;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set('vivace.block.manager', BlockServiceManager::class)
        ->public()
        ->args([
            abstract_arg('container of block services'),
            param('vivace.block.container.types'),
        ]);

    $services->set('vivace.block.menu.registry', MenuRegistry::class)
        ->public();

    $services->set('vivace.block.context_manager.default', BlockContextManager::class)
        ->public()
        ->args([
            service('vivace.block.loader.chain'),
            service('vivace.block.manager'),
            service('logger')->nullOnInvalid(),
        ]);

    $services->set('vivace.block.renderer.default', BlockRenderer::class)
        ->public()
        ->args([
            service('vivace.block.manager'),
            service('vivace.block.exception.strategy.manager'),
            service('logger')->nullOnInvalid(),
        ]);

    $services->set('vivace.block.twig.extension', BlockExtension::class)
        ->tag('twig.extension')
        ->args([
            service('vivace.block.templating.helper'),
        ]);

    $services->set('vivace.block.templating.helper', BlockHelper::class)
        ->tag('twig.runtime')
        ->tag('kernel.reset', ['method' => 'reset'])
        ->args([
            service('vivace.block.renderer'),
            service('vivace.block.context_manager'),
            service('event_dispatcher'),
            service('debug.stopwatch')->nullOnInvalid(),
            service('vivace.block.exception.strategy.manager'),
            service('logger')->nullOnInvalid(),
        ]);

    $services->set('vivace.block.loader.chain', BlockLoaderChain::class)
        ->args([
            abstract_arg('loaders array'),
        ]);

    $services->set('vivace.block.loader.service', ServiceLoader::class)
        ->tag('vivace.block.loader')
        ->args([
            abstract_arg('types array'),
        ]);

    $services->set('vivace.block.twig.global', GlobalVariables::class)
        ->args([
            abstract_arg('templates array'),
        ]);

    $services->alias(BlockHelper::class, 'vivace.block.templating.helper');
};
