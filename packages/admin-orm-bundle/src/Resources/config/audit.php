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

use Vivace\AdminORMBundle\Block\AuditBlockService;
use Vivace\AdminORMBundle\Model\AuditReader;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.audit.orm.reader', AuditReader::class)
            ->public()
            ->tag('vivace.admin.audit_reader')
            ->args([
                service('simplethings_entityaudit.reader')->ignoreOnInvalid(),
            ])

        ->set('vivace.admin_orm.block.audit', AuditBlockService::class)
            ->tag('vivace.block')
            ->args([
                service('twig'),
                service('simplethings_entityaudit.reader')->ignoreOnInvalid(),
            ]);
};
