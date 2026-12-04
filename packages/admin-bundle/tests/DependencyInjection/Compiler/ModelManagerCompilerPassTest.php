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

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Exception\LogicException;
use Vivace\AdminBundle\DependencyInjection\Compiler\ModelManagerCompilerPass;
use Vivace\AdminBundle\Maker\AdminMaker;
use Vivace\AdminBundle\Model\ModelManagerInterface;
use Vivace\AdminBundle\Tests\App\Model\ModelManager;

/**
 * @author Gaurav Singh Faujdar <faujdar@gmail.com>
 */
final class ModelManagerCompilerPassTest extends TestCase
{
    public function testProcess(): void
    {
        $adminMaker = new Definition(AdminMaker::class);
        $adminMaker->setArguments([
            '',
            [],
        ]);

        $containerBuilder = new ContainerBuilder();
        $containerBuilder->setDefinition('vivace.admin.maker', $adminMaker);
        $containerBuilder->setParameter('kernel.bundles', ['MakerBundle' => 'MakerBundle']);

        $compilerPass = new ModelManagerCompilerPass();
        $compilerPass->process($containerBuilder);

        $modelManagers = $adminMaker->getArgument(1);
        static::assertIsArray($modelManagers);
        static::assertCount(0, $modelManagers);
    }

    public function testProcessWithTaggedManagerDefinition(): void
    {
        $adminMaker = new Definition(AdminMaker::class);
        $adminMaker->setArguments([
            '',
            [],
        ]);
        $containerBuilder = new ContainerBuilder();
        $containerBuilder->setParameter('kernel.bundles', ['MakerBundle' => 'MakerBundle']);
        $containerBuilder->setDefinition('vivace.admin.maker', $adminMaker);

        $managerDefinition = new Definition(ModelManager::class);
        $managerDefinition->addTag(ModelManagerCompilerPass::MANAGER_TAG);

        $containerBuilder->setDefinition('vivace.admin.manager.test', $managerDefinition);

        $compilerPass = new ModelManagerCompilerPass();
        $compilerPass->process($containerBuilder);

        $modelManagers = $adminMaker->getArgument(1);
        static::assertIsArray($modelManagers);
        static::assertCount(1, $modelManagers);
    }

    public function testProcessWithInvalidTaggedManagerDefinition(): void
    {
        $adminMaker = new Definition(AdminMaker::class);
        $adminMaker->setArguments([
            '',
            [],
        ]);

        $containerBuilder = new ContainerBuilder();
        $containerBuilder->setParameter('kernel.bundles', ['MakerBundle' => 'MakerBundle']);
        $containerBuilder->setDefinition('vivace.admin.maker', $adminMaker);

        $managerDefinition = new Definition(\stdClass::class);
        $managerDefinition->addTag(ModelManagerCompilerPass::MANAGER_TAG);

        $containerBuilder->setDefinition('vivace.admin.manager.test', $managerDefinition);

        $compilerPass = new ModelManagerCompilerPass();

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(\sprintf('Service "vivace.admin.manager.test" must implement `%s`.', ModelManagerInterface::class));

        $compilerPass->process($containerBuilder);
    }
}
