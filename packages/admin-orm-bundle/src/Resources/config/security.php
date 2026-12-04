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

use Vivace\AdminORMBundle\Util\ObjectAclManipulator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->parameters()

        ->set('vivace.admin.manipulator.acl.object.orm.class', ObjectAclManipulator::class);

    $containerConfigurator->services()

        ->set('vivace.admin.manipulator.acl.object.orm', (string) param('vivace.admin.manipulator.acl.object.orm.class'))
            ->public()
            ->args([
                service('doctrine'),
            ]);
};
