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

use Vivace\AdminBundle\Command\ExplainAdminCommand;
use Vivace\AdminBundle\Command\ListAdminCommand;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.command.explain', ExplainAdminCommand::class)
            ->tag('console.command')
            ->args([
                service('vivace.admin.pool'),
            ])

        ->set('vivace.admin.command.list', ListAdminCommand::class)
            ->tag('console.command')
            ->args([
                service('vivace.admin.pool'),
            ]);
};
