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

namespace Vivace\BlockBundle\DependencyInjection;

use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Symfony\Component\DependencyInjection\Reference;
use Vivace\BlockBundle\Profiler\DataCollector\BlockDataCollector;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */
final class VivaceBlockExtension extends Extension
{
    /**
     * @param mixed[] $config
     */
    public function getConfiguration(array $config, ContainerBuilder $container): ConfigurationInterface
    {
        return new Configuration([
            'VivaceBlockBundle default template' => '@VivaceBlock/Block/block_container.html.twig',
        ]);
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
        /** @var array<string, mixed> $bundles */
        $bundles = $container->getParameter('kernel.bundles');

        $processor = new Processor();
        $configuration = $this->getConfiguration($configs, $container);
        $config = $processor->processConfiguration($configuration, $configs);

        // Symfony resolves parameters in the given configs, but not in the default values of the config tree,
        // so the default "%kernel.debug%" would stay a string and always enable the profiler.
        if ('%kernel.debug%' === $config['profiler']['enabled'] && $container->hasParameter('kernel.debug')) {
            $config['profiler']['enabled'] = (bool) $container->getParameter('kernel.debug');
        }

        $loader = new PhpFileLoader($container, new FileLocator(__DIR__.'/../Resources/config'));
        $loader->load('block.php');

        if (isset($bundles['KnpMenuBundle'])) {
            $loader->load('knp_block.php');
        }

        $loader->load('form.php');
        $loader->load('core.php');
        $loader->load('exception.php');
        $loader->load('commands.php');

        $this->configureBlockContainers($container, $config);
        $this->configureTemplateBlock($container, $config);
        $this->configureContext($container, $config);
        $this->configureLoaderChain($container, $config);
        $this->configureForm($container, $config);
        $this->configureProfiler($container, $config);
        $this->configureException($container, $config);

        if (null === $config['templates']['block_base']) {
            $config['templates']['block_base'] = '@VivaceBlock/Block/block_base.html.twig';
            $config['templates']['block_container'] = '@VivaceBlock/Block/block_container.html.twig';
        }

        $container->getDefinition('vivace.block.twig.global')->replaceArgument(0, $config['templates']);
    }

    public function getNamespace(): string
    {
        return 'https://vivace-project.org/schema/dic/block';
    }

    /**
     * @param array<string, mixed> $config
     */
    private function configureBlockContainers(ContainerBuilder $container, array $config): void
    {
        $container->setParameter('vivace.block.container.types', $config['container']['types']);

        $container->getDefinition('vivace.block.form.type.container_template')->replaceArgument(0, $config['container']['templates']);
    }

    /**
     * Restricts the templates of the template block to the configured ones, if any.
     *
     * @param array<string, mixed> $config
     */
    private function configureTemplateBlock(ContainerBuilder $container, array $config): void
    {
        $templates = [];
        foreach ($config['blocks']['vivace.block.service.template']['templates'] ?? [] as $template) {
            $templates[$template['name']] = $template['template'];
        }

        $container->getDefinition('vivace.block.service.template')->setArgument(1, $templates);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function configureContext(ContainerBuilder $container, array $config): void
    {
        $container->setParameter($this->getAlias().'.blocks', $config['blocks']);
        $container->setParameter($this->getAlias().'.blocks_by_class', $config['blocks_by_class']);

        $container->setAlias('vivace.block.context_manager', $config['context_manager']);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function configureLoaderChain(ContainerBuilder $container, array $config): void
    {
        $types = [];
        foreach ($config['blocks'] as $service => $settings) {
            $types[] = $service;
        }

        $container->setParameter('vivace_blocks.block_types', $types);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function configureForm(ContainerBuilder $container, array $config): void
    {
        $defaults = $config['default_contexts'];

        $contexts = [];

        foreach ($config['blocks'] as $service => $settings) {
            if (0 === \count($settings['contexts'])) {
                $settings['contexts'] = $defaults;
            }

            foreach ($settings['contexts'] as $context) {
                $contexts[$context] ??= [];

                $contexts[$context][] = $service;
            }
        }

        $container->setParameter('vivace_blocks.default_contexts', $defaults);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function configureProfiler(ContainerBuilder $container, array $config): void
    {
        $container->setAlias('vivace.block.renderer', 'vivace.block.renderer.default');

        if (false === $config['profiler']['enabled']) {
            // without the profiler nobody reads the traces, so the helper does not collect them
            $container->getDefinition('vivace.block.templating.helper')->replaceArgument(3, null);

            return;
        }

        // add the block data collector
        $definition = new Definition(BlockDataCollector::class);
        $definition->setPublic(false);
        $definition->addTag('data_collector', ['id' => 'block', 'template' => $config['profiler']['template']]);
        $definition->addArgument(new Reference('vivace.block.templating.helper'));
        $definition->addArgument($config['container']['types']);

        $container->setDefinition('vivace.block.data_collector', $definition);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function configureException(ContainerBuilder $container, array $config): void
    {
        // retrieve available filters
        $filters = [];
        foreach ($config['exception']['filters'] as $name => $filter) {
            $filters[$name] = $filter;
        }

        // retrieve available renderers
        $renderers = [];
        foreach ($config['exception']['renderers'] as $name => $renderer) {
            $renderers[$name] = $renderer;
        }

        // retrieve block customization
        $blockFilters = [];
        $blockRenderers = [];
        foreach ($config['blocks'] as $service => $settings) {
            if (isset($settings['exception']['filter'])) {
                $blockFilters[$service] = $settings['exception']['filter'];
            }
            if (isset($settings['exception']['renderer'])) {
                $blockRenderers[$service] = $settings['exception']['renderer'];
            }
        }

        $definition = $container->getDefinition('vivace.block.exception.strategy.manager');
        $definition->replaceArgument(1, $filters);
        $definition->replaceArgument(2, $renderers);
        $definition->replaceArgument(3, $blockFilters);
        $definition->replaceArgument(4, $blockRenderers);

        // retrieve default values
        $defaultFilter = $config['exception']['default']['filter'];
        $defaultRenderer = $config['exception']['default']['renderer'];
        $definition->addMethodCall('setDefaultFilter', [$defaultFilter]);
        $definition->addMethodCall('setDefaultRenderer', [$defaultRenderer]);
    }
}
