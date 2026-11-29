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

use Vivace\BlockBundle\Exception\BlockExceptionInterface;
use Vivace\BlockBundle\Exception\Filter\DebugOnlyFilter;
use Vivace\BlockBundle\Exception\Filter\IgnoreClassFilter;
use Vivace\BlockBundle\Exception\Filter\KeepAllFilter;
use Vivace\BlockBundle\Exception\Filter\KeepNoneFilter;
use Vivace\BlockBundle\Exception\Renderer\InlineDebugRenderer;
use Vivace\BlockBundle\Exception\Renderer\InlineRenderer;
use Vivace\BlockBundle\Exception\Renderer\MonkeyThrowRenderer;
use Vivace\BlockBundle\Exception\Strategy\StrategyManager;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set('vivace.block.exception.strategy.manager', StrategyManager::class)
        ->args([
            service('service_container'),
            abstract_arg('filters array'),
            abstract_arg('renderers array'),
            abstract_arg('block filters array'),
            abstract_arg('block renderers array'),
        ]);

    $services->set('vivace.block.exception.filter.keep_none', KeepNoneFilter::class)
        ->public();

    $services->set('vivace.block.exception.filter.keep_all', KeepAllFilter::class)
        ->public();

    $services->set('vivace.block.exception.filter.debug_only', DebugOnlyFilter::class)
        ->public()
        ->args([
            param('kernel.debug'),
        ]);

    $services->set('vivace.block.exception.filter.ignore_block_exception', IgnoreClassFilter::class)
        ->public()
        ->args([
            BlockExceptionInterface::class,
        ]);

    $services->set('vivace.block.exception.renderer.inline', InlineRenderer::class)
        ->public()
        ->args([
            service('twig'),
            '@VivaceBlock/Block/block_exception.html.twig',
            param('kernel.debug'),
        ]);

    $services->set('vivace.block.exception.renderer.inline_debug', InlineDebugRenderer::class)
        ->public()
        ->args([
            service('twig'),
            '@VivaceBlock/Block/block_exception_debug.html.twig',
            param('kernel.debug'),
            true,
        ]);

    $services->set('vivace.block.exception.renderer.throw', MonkeyThrowRenderer::class)
        ->public();
};
