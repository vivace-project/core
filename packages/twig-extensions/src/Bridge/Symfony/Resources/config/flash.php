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

use Vivace\Twig\Extension\FlashMessageExtension;
use Vivace\Twig\Extension\FlashMessageRuntime;
use Vivace\Twig\FlashMessage\FlashManager;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->parameters()

        ->set('vivace.twig.flashmessage.manager.class', FlashManager::class)

        ->set('vivace.twig.extension.flashmessage.class', FlashMessageExtension::class);

    $containerConfigurator->services()

        ->set('vivace.twig.flashmessage.manager', '%vivace.twig.flashmessage.manager.class%')
            ->public()
            ->tag('vivace.status.renderer')
            ->args([
                service('request_stack'),
                abstract_arg('Vivace flash message types array (defined in configuration)'),
                abstract_arg('Css classes associated with the types'),
            ])

        ->set('vivace.twig.flashmessage.twig.runtime', FlashMessageRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('vivace.twig.flashmessage.manager'),
            ])

        ->set('vivace.twig.flashmessage.twig.extension', '%vivace.twig.extension.flashmessage.class%')
            ->public()
            ->tag('twig.extension');
};
