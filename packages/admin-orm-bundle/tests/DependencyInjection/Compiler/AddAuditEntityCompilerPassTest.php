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
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Vivace\AdminORMBundle\DependencyInjection\Compiler\AddAuditEntityCompilerPass;
use Vivace\AdminORMBundle\Tests\Fixtures\Entity\Product;
use Vivace\AdminORMBundle\Tests\Fixtures\Entity\SimpleEntity;
use Vivace\AdminORMBundle\Tests\Fixtures\Entity\UuidEntity;
use Vivace\AdminORMBundle\Tests\Fixtures\Entity\VersionedEntity;

final class AddAuditEntityCompilerPassTest extends AbstractCompilerPassTestCase
{
    /**
     * @phpstan-return iterable<array-key, array{bool, array<string, array{audit?: bool|null, class: class-string}>, class-string[]}>
     */
    public static function provideProcessCases(): iterable
    {
        yield [
            true,
            [
                'admin1' => ['audit' => null,  'class' => Product::class],
                'admin2' => ['audit' => true,  'class' => SimpleEntity::class],
                'admin3' => ['audit' => false, 'class' => UuidEntity::class],
                'admin4' => ['class' => VersionedEntity::class],
            ],
            [
                Product::class,
                SimpleEntity::class,
                VersionedEntity::class,
            ],
        ];
        yield [
            false,
            [
                'admin1' => ['audit' => null,  'class' => Product::class],
                'admin2' => ['audit' => true,  'class' => SimpleEntity::class],
                'admin3' => ['audit' => false, 'class' => UuidEntity::class],
                'admin4' => ['class' => VersionedEntity::class],
            ],
            [
                SimpleEntity::class,
            ],
        ];
    }

    /**
     * @phpstan-param array<string, array{audit?: bool|null, class: class-string}> $services
     * @phpstan-param class-string[] $expectedAuditedEntities
     */
    #[DataProvider('provideProcessCases')]
    public function testProcess(bool $force, array $services, array $expectedAuditedEntities): void
    {
        $this->setDefinition('simplethings_entityaudit.config', new Definition());
        $this->setDefinition('vivace.admin.audit.manager', new Definition());

        $this->setParameter('vivace_admin_orm.audit.force', $force);
        $this->setParameter('simplethings.entityaudit.audited_entities', []);

        foreach ($services as $serviceId => $service) {
            $definition = new Definition();

            $attributes = [
                'manager_type' => 'orm',
                'model_class' => $service['class'],
            ];

            if (isset($service['audit'])) {
                $attributes['audit'] = $service['audit'];
            }

            $definition->addTag('vivace.admin', $attributes);

            $this->setDefinition($serviceId, $definition);
        }

        $this->compile();

        static::assertContainerBuilderHasParameter('simplethings.entityaudit.audited_entities', $expectedAuditedEntities);
    }

    protected function registerCompilerPass(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new AddAuditEntityCompilerPass());
    }
}
