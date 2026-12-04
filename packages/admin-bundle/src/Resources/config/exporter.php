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

use Vivace\AdminBundle\Bridge\Exporter\AdminExporter;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.admin_exporter', AdminExporter::class)
            ->args([
                service('vivace.exporter.exporter'),
            ])

        ->alias(AdminExporter::class, 'vivace.admin.admin_exporter');
};
