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

namespace Vivace\Form\Tests\Bridge\Symfony\DependencyInjection;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use Symfony\Bundle\TwigBundle\DependencyInjection\TwigExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Vivace\Form\Bridge\Symfony\DependencyInjection\VivaceFormExtension;

final class VivaceFormExtensionTest extends AbstractExtensionTestCase
{
    public function testAfterLoadingTheWrappingParameterIsSet(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load();
        static::assertContainerBuilderHasParameter(
            'vivace.form.form_type'
        );
        static::assertSame(
            'standard',
            $this->container->getParameter(
                'vivace.form.form_type'
            )
        );
    }

    public function testHorizontalFormTypeMeansNoWrapping(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load([
            'form_type' => 'horizontal',
        ]);
        static::assertContainerBuilderHasParameter(
            'vivace.form.form_type'
        );
        static::assertSame(
            'horizontal',
            $this->container->getParameter(
                'vivace.form.form_type'
            )
        );
    }

    public function testPrepend(): void
    {
        $containerBuilder = new ContainerBuilder();
        $containerBuilder->registerExtension(new class extends Extension {
            /**
             * @phpstan-throws void
             */
            public function load(array $configs, ContainerBuilder $container): void
            {
            }

            /**
             * @phpstan-throws void
             */
            public function getAlias(): string
            {
                return 'vivace_admin';
            }
        });
        $containerBuilder->loadFromExtension('vivace_admin', [
            'some_key_we_do_not_care_about' => 42,
            'options' => ['form_type' => 'standard'],
        ]);
        $containerBuilder->loadFromExtension('vivace_admin', [
            'options' => ['form_type' => 'horizontal'],
        ]);

        static::assertSame([], $containerBuilder->getExtensionConfig('vivace_form'));

        $extension = new VivaceFormExtension();
        $extension->prepend($containerBuilder);

        static::assertSame([
            ['form_type' => 'horizontal'],
            ['form_type' => 'standard'],
        ], $containerBuilder->getExtensionConfig('vivace_form'));
    }

    public function testTwigConfigParameterIsSetting(): void
    {
        $fakeContainer = $this->getMockBuilder(ContainerBuilder::class)
            ->onlyMethods(['hasExtension', 'prependExtensionConfig'])
            ->getMock();

        $fakeContainer->expects(static::once())
            ->method('hasExtension')
            ->with(static::equalTo('twig'))
            ->willReturn(true);

        $fakeContainer->expects(static::once())
            ->method('prependExtensionConfig')
            ->with('twig', ['form_themes' => ['@VivaceForm/Form/datepicker.html.twig']]);

        foreach ($this->getContainerExtensions() as $extension) {
            if ($extension instanceof PrependExtensionInterface) {
                $extension->prepend($fakeContainer);
            }
        }
    }

    public function testTwigConfigParameterIsSet(): void
    {
        $fakeTwigExtension = $this->getMockBuilder(Extension::class)->onlyMethods(['load', 'getAlias'])->getMock();

        $fakeTwigExtension->expects(static::any())
            ->method('getAlias')
            ->willReturn('twig');

        $this->container->registerExtension($fakeTwigExtension);

        $this->load();

        $twigConfigurations = $this->container->getExtensionConfig('twig');

        static::assertArrayHasKey(0, $twigConfigurations);
        static::assertArrayHasKey('form_themes', $twigConfigurations[0]);
        static::assertSame(['@VivaceForm/Form/datepicker.html.twig'], $twigConfigurations[0]['form_themes']);
    }

    public function testTwigBundleLoadParameter(): void
    {
        $this->setParameter('kernel.bundles', [
            VivaceFormExtension::class => true,
        ]);
        $this->setParameter('kernel.bundles_metadata', []);
        $this->setParameter('kernel.project_dir', __DIR__);
        $this->setParameter('kernel.root_dir', __DIR__);
        $this->setParameter('kernel.build_dir', __DIR__);
        $this->setParameter('kernel.cache_dir', __DIR__);
        $this->setParameter('kernel.debug', false);

        $this->container->registerExtension(new TwigExtension());
        $this->compile();

        /**
         * @var string[] $resources
         */
        $resources = $this->container->getParameter('twig.form.resources');
        static::assertContains('@VivaceForm/Form/datepicker.html.twig', $resources);
    }

    public function testTwigConfigParameterIsNotSet(): void
    {
        $this->load();

        $twigConfigurations = $this->container->getExtensionConfig('twig');

        static::assertArrayNotHasKey(0, $twigConfigurations);
    }

    protected function getContainerExtensions(): array
    {
        return [
            new VivaceFormExtension(),
        ];
    }
}
