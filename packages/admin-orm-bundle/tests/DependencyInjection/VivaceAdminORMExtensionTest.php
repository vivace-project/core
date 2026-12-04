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

namespace Vivace\AdminORMBundle\Tests\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Vivace\AdminORMBundle\DependencyInjection\VivaceAdminORMExtension;

final class VivaceAdminORMExtensionTest extends TestCase
{
    public function testEntityManagerSetFactory(): void
    {
        $configuration = new ContainerBuilder();
        $configuration->setParameter('kernel.bundles', ['SimpleThingsEntityAuditBundle' => true]);
        $loader = new VivaceAdminORMExtension();
        $loader->load([], $configuration);

        $definition = $configuration->getDefinition('vivace.admin.entity_manager');

        static::assertNotNull($definition->getFactory());
        static::assertNotFalse($configuration->getParameter('vivace_admin_orm.audit.force'));
    }
}
