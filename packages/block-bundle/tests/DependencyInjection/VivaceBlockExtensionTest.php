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

namespace Vivace\BlockBundle\Tests\DependencyInjection;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\DependencyInjection\Reference;
use Vivace\BlockBundle\DependencyInjection\VivaceBlockExtension;

final class VivaceBlockExtensionTest extends AbstractExtensionTestCase
{
    public function testLoadDefault(): void
    {
        $this->setParameter('kernel.bundles', []);
        $this->load();

        $this->assertContainerBuilderHasService('vivace.block.service.container');
        $this->assertContainerBuilderHasService('vivace.block.service.empty');
        $this->assertContainerBuilderHasService('vivace.block.service.text');
        $this->assertContainerBuilderHasService('vivace.block.service.rss');
        $this->assertContainerBuilderHasService('vivace.block.service.template');

        $this->assertContainerBuilderNotHasService('vivace.block.service.menu');
    }

    public function testLoadWithKnpMenuBundle(): void
    {
        $this->setParameter('kernel.bundles', ['KnpMenuBundle' => true]);
        $this->load();

        $this->assertContainerBuilderHasService('vivace.block.service.menu');
    }

    public function testTemplateBlockGetsConfiguredTemplates(): void
    {
        $this->setParameter('kernel.bundles', []);
        $this->load(['blocks' => [
            'vivace.block.service.template' => [
                'templates' => [
                    ['name' => 'Teaser', 'template' => '@App/Block/teaser.html.twig'],
                    ['name' => 'Banner', 'template' => '@App/Block/banner.html.twig'],
                ],
            ],
        ]]);

        $this->assertContainerBuilderHasServiceDefinitionWithArgument('vivace.block.service.template', 1, [
            'Teaser' => '@App/Block/teaser.html.twig',
            'Banner' => '@App/Block/banner.html.twig',
        ]);
    }

    /**
     * @return iterable<string, array{bool, array<string, mixed>, bool}>
     */
    public static function provideProfilerCases(): iterable
    {
        yield 'default without debug' => [false, [], false];
        yield 'default with debug' => [true, [], true];
        yield 'explicitly disabled with debug' => [true, ['profiler' => ['enabled' => false]], false];
        yield 'explicitly enabled without debug' => [false, ['profiler' => ['enabled' => true]], true];
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('provideProfilerCases')]
    public function testProfiler(bool $debug, array $config, bool $expectDataCollector): void
    {
        $this->setParameter('kernel.bundles', []);
        $this->setParameter('kernel.debug', $debug);
        $this->load($config);

        static::assertSame($expectDataCollector, $this->container->hasDefinition('vivace.block.data_collector'));
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('provideProfilerCases')]
    public function testBlockHelperGetsStopwatchOnlyWithProfiler(bool $debug, array $config, bool $profilerEnabled): void
    {
        $this->setParameter('kernel.bundles', []);
        $this->setParameter('kernel.debug', $debug);
        $this->load($config);

        $stopwatch = $this->container->getDefinition('vivace.block.templating.helper')->getArgument(3);

        if ($profilerEnabled) {
            static::assertInstanceOf(Reference::class, $stopwatch);
            static::assertSame('debug.stopwatch', (string) $stopwatch);
        } else {
            static::assertNull($stopwatch);
        }
    }

    protected function getContainerExtensions(): array
    {
        return [
            new VivaceBlockExtension(),
        ];
    }
}
