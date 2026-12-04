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
use Vivace\AdminBundle\DependencyInjection\Admin\TaggedAdminInterface;
use Vivace\AdminBundle\DependencyInjection\Compiler\AdminSearchCompilerPass;
use Vivace\AdminBundle\Tests\Fixtures\Admin\PostAdmin;
use Vivace\AdminBundle\Tests\Fixtures\Bundle\Entity\Post;

/**
 * @author Javier Spagnoletti <phansys@gmail.com>
 */
final class AdminSearchCompilerPassTest extends AbstractCompilerPassTestCase
{
    public function testProcess(): void
    {
        $adminFooDefinition = new Definition(PostAdmin::class);
        $adminFooDefinition->addTag(TaggedAdminInterface::ADMIN_TAG, [
            'code' => 'admin_foo_code',
            'model_class' => Post::class,
            'global_search' => true,
        ]);
        $this->setDefinition('admin.foo', $adminFooDefinition);

        $adminBarDefinition = new Definition(PostAdmin::class);
        $adminBarDefinition->addTag(TaggedAdminInterface::ADMIN_TAG, [
            'code' => 'admin_bar_code',
            'model_class' => Post::class,
            'global_search' => false,
        ]);
        $this->setDefinition('admin.bar', $adminBarDefinition);

        $adminBazDefinition = new Definition(PostAdmin::class);
        $adminBazDefinition->addTag(TaggedAdminInterface::ADMIN_TAG, [
            'code' => 'admin_baz_code',
            'model_class' => Post::class,
            'some_attribute' => 42,
        ]);
        $this->setDefinition('admin.baz', $adminBazDefinition);

        $searchHandlerDefinition = new Definition();
        $this->setDefinition('vivace.admin.search.handler', $searchHandlerDefinition);

        $this->compile();

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace.admin.search.handler',
            'configureAdminSearch',
            [['admin_foo_code' => true, 'admin_bar_code' => false]]
        );
    }

    protected function registerCompilerPass(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new AdminSearchCompilerPass());
    }
}
