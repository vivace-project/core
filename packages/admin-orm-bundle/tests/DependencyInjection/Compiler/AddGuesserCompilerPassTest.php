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
use Symfony\Component\DependencyInjection\Reference;
use Vivace\AdminBundle\FieldDescription\TypeGuesserChain;
use Vivace\AdminORMBundle\DependencyInjection\Compiler\AddGuesserCompilerPass;

final class AddGuesserCompilerPassTest extends AbstractCompilerPassTestCase
{
    public function testProcess(): void
    {
        $guesser = new Definition(TypeGuesserChain::class);
        $guesser->setArgument(0, []);
        $this->setDefinition('vivace.admin.guesser.orm_list_chain', $guesser);
        $this->setDefinition('vivace.admin.guesser.orm_datagrid_chain', $guesser);
        $this->setDefinition('vivace.admin.guesser.orm_show_chain', $guesser);

        $tagged = new Definition();
        $tagged->addTag('vivace.admin.guesser.orm_list');
        $tagged->addTag('vivace.admin.guesser.orm_datagrid');
        $tagged->addTag('vivace.admin.guesser.orm_show');
        $this->setDefinition('random_service', $tagged);

        $this->compile();

        static::assertContainerBuilderHasServiceDefinitionWithArgument(
            'vivace.admin.guesser.orm_list_chain',
            0,
            [new Reference('random_service')]
        );

        static::assertContainerBuilderHasServiceDefinitionWithArgument(
            'vivace.admin.guesser.orm_datagrid_chain',
            0,
            [new Reference('random_service')]
        );

        static::assertContainerBuilderHasServiceDefinitionWithArgument(
            'vivace.admin.guesser.orm_show_chain',
            0,
            [new Reference('random_service')]
        );
    }

    protected function registerCompilerPass(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new AddGuesserCompilerPass());
    }
}
