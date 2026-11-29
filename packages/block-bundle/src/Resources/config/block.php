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

use Vivace\BlockBundle\Block\Service\ContainerBlockService;
use Vivace\BlockBundle\Block\Service\EmptyBlockService;
use Vivace\BlockBundle\Block\Service\RssBlockService;
use Vivace\BlockBundle\Block\Service\TemplateBlockService;
use Vivace\BlockBundle\Block\Service\TextBlockService;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set('vivace.block.service.container', ContainerBlockService::class)
        ->tag('vivace.block')
        ->args([
            service('twig'),
        ]);

    $services->set('vivace.block.service.empty', EmptyBlockService::class)
        ->tag('vivace.block')
        ->args([
            service('twig'),
        ]);

    $services->set('vivace.block.service.text', TextBlockService::class)
        ->tag('vivace.block')
        ->args([
            service('twig'),
        ]);

    $services->set('vivace.block.service.rss', RssBlockService::class)
        ->tag('vivace.block')
        ->args([
            service('twig'),
        ])
        ->arg('$httpClient', service('http_client')->nullOnInvalid());

    $services->set('vivace.block.service.template', TemplateBlockService::class)
        ->tag('vivace.block')
        ->args([
            service('twig'),
        ]);
};
