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

namespace Vivace\AdminORMBundle\Tests\DependencyInjection\Compiler;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractCompilerPassTestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Vivace\AdminORMBundle\DependencyInjection\Compiler\AddTemplatesCompilerPass;

final class AddTemplatesCompilerPassTest extends AbstractCompilerPassTestCase
{
    public function testDefaultBehavior(): void
    {
        $admin = new Definition(null);
        $admin->addMethodCall('setFilterTheme', [['custom_call.twig.html']]);
        $admin->addTag('vivace.admin', ['manager_type' => 'orm']);

        $this->setDefinition('my.admin', $admin);

        $this->compile();

        static::assertContainerBuilderHasServiceDefinitionWithMethodCall('my.admin', 'setFilterTheme', [['@VivaceAdminORM/Form/filter_admin_fields.html.twig', 'custom_call.twig.html']]);
        static::assertContainerBuilderHasServiceDefinitionWithMethodCall('my.admin', 'setFormTheme', [['@VivaceAdminORM/Form/form_admin_fields.html.twig']]);
    }

    protected function registerCompilerPass(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new AddTemplatesCompilerPass());
    }
}
