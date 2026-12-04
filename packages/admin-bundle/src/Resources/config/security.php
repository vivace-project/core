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

use Vivace\AdminBundle\Security\Handler\NoopSecurityHandler;
use Vivace\AdminBundle\Security\Handler\RoleSecurityHandler;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->parameters()

        ->set('vivace.admin.security.handler.noop.class', NoopSecurityHandler::class)

        ->set('vivace.admin.security.handler.role.class', RoleSecurityHandler::class);

    $containerConfigurator->services()

        ->set('vivace.admin.security.handler.noop', (string) param('vivace.admin.security.handler.noop.class'))

        ->set('vivace.admin.security.handler.role', (string) param('vivace.admin.security.handler.role.class'))
            ->args([
                service('security.authorization_checker'),
                param('vivace.admin.configuration.security.role_super_admin'),
            ]);
};
