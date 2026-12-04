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

namespace Vivace\AdminBundle\Tests\DependencyInjection\Compiler;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractCompilerPassTestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Vivace\AdminBundle\Controller\CRUDController;
use Vivace\AdminBundle\DependencyInjection\Compiler\AdminMakerCompilerPass;
use Vivace\AdminBundle\Maker\AdminMaker;

final class AdminMakerCompilerPassTest extends AbstractCompilerPassTestCase
{
    public function testDoesNothingWithoutAdminMaker(): void
    {
        $this->compile();

        self::assertContainerBuilderNotHasService('vivace.admin.maker');
    }

    public function testDoesNothingWithoutDefaultControllerParameter(): void
    {
        $definition = new Definition(AdminMaker::class);
        $definition->setArguments([
            'dir',
            [],
            CRUDController::class,
        ]);
        $this->container->setDefinition('vivace.admin.maker', $definition);

        $this->compile();

        self::assertContainerBuilderHasServiceDefinitionWithArgument(
            'vivace.admin.maker',
            2,
            CRUDController::class
        );
    }

    public function testDoesNothingWithoutDefaultControllerNotBeingAService(): void
    {
        $definition = new Definition(AdminMaker::class);
        $definition->setArguments([
            'dir',
            [],
            CRUDController::class,
        ]);
        $this->container->setDefinition('vivace.admin.maker', $definition);

        $this->container->setParameter('vivace.admin.configuration.default_controller', CRUDController::class);

        $this->compile();

        self::assertContainerBuilderHasServiceDefinitionWithArgument(
            'vivace.admin.maker',
            2,
            CRUDController::class
        );
    }

    public function testReplacesTheServiceArgumentWithClassName(): void
    {
        $definition = new Definition(AdminMaker::class);
        $definition->setArguments([
            'dir',
            [],
            'vivace.admin.controller.crud',
        ]);
        $this->container->setDefinition('vivace.admin.maker', $definition);

        $definition = new Definition(CRUDController::class);
        $this->container->setDefinition('vivace.admin.controller.crud', $definition);

        $this->container->setParameter('vivace.admin.configuration.default_controller', 'vivace.admin.controller.crud');

        $this->compile();

        self::assertContainerBuilderHasServiceDefinitionWithArgument(
            'vivace.admin.maker',
            2,
            CRUDController::class
        );
    }

    protected function registerCompilerPass(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new AdminMakerCompilerPass());
    }
}
