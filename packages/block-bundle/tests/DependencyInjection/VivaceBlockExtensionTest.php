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

    protected function getContainerExtensions(): array
    {
        return [
            new VivaceBlockExtension(),
        ];
    }
}
