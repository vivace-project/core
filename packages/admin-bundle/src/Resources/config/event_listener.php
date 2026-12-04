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

use Vivace\AdminBundle\EventListener\ConfigureCRUDControllerListener;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        // @phpstan-ignore-next-line classConstant.internalClass
        ->set('vivace.admin.event_listener.configure_crud_controller', ConfigureCRUDControllerListener::class)
            ->tag('kernel.event_subscriber');
};
