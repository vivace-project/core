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

use Vivace\AdminBundle\Command\GenerateObjectAclCommand;
use Vivace\AdminBundle\Command\SetupAclCommand;
use Vivace\AdminBundle\Security\Acl\Permission\MaskBuilder;
use Vivace\AdminBundle\Security\Handler\AclSecurityHandler;
use Vivace\AdminBundle\Util\AdminAclManipulator;
use Vivace\AdminBundle\Util\AdminObjectAclManipulator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->parameters()
        ->set('vivace.admin.security.handler.acl.class', AclSecurityHandler::class)

        ->set('vivace.admin.security.mask.builder.class', MaskBuilder::class)

        ->set('vivace.admin.manipulator.acl.admin.class', AdminAclManipulator::class)

        ->set('vivace.admin.object.manipulator.acl.admin.class', AdminObjectAclManipulator::class);

    $containerConfigurator->services()
        ->set('vivace.admin.command.generate_object_acl', GenerateObjectAclCommand::class)
            ->tag('console.command')
            ->args([
                service('vivace.admin.pool'),
                abstract_arg('acl object manipulators'),
            ])

        ->set('vivace.admin.command.setup_acl', SetupAclCommand::class)
            ->tag('console.command')
            ->args([
                service('vivace.admin.pool'),
                service('vivace.admin.manipulator.acl.admin'),
            ])

        ->set('vivace.admin.security.handler.acl', (string) param('vivace.admin.security.handler.acl.class'))
            ->args([
                service('security.token_storage'),
                service('security.authorization_checker'),
                service('security.acl.provider')->nullOnInvalid(),
                param('vivace.admin.security.mask.builder.class'),
                param('vivace.admin.configuration.security.role_super_admin'),
            ])
            ->call('setAdminPermissions', [param('vivace.admin.configuration.security.admin_permissions')])
            ->call('setObjectPermissions', [param('vivace.admin.configuration.security.object_permissions')])

        ->set('vivace.admin.manipulator.acl.admin', (string) param('vivace.admin.manipulator.acl.admin.class'))
            ->args([
                param('vivace.admin.security.mask.builder.class'),
            ])

        ->set('vivace.admin.object.manipulator.acl.admin', (string) param('vivace.admin.object.manipulator.acl.admin.class'))
            ->args([
                service('form.factory'),
                param('vivace.admin.security.mask.builder.class'),
            ])

        ->alias(AdminObjectAclManipulator::class, 'vivace.admin.object.manipulator.acl.admin');
};
