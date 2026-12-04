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

namespace Vivace\AdminBundle\Tests\DependencyInjection;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;
use Vivace\AdminBundle\Admin\BreadcrumbsBuilderInterface;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\Bridge\Exporter\AdminExporter;
use Vivace\AdminBundle\DependencyInjection\Compiler\AddAuditReadersCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\ModelManagerCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Configuration;
use Vivace\AdminBundle\DependencyInjection\VivaceAdminExtension;
use Vivace\AdminBundle\Filter\FilterFactoryInterface;
use Vivace\AdminBundle\Filter\Persister\FilterPersisterInterface;
use Vivace\AdminBundle\Model\AuditManagerInterface;
use Vivace\AdminBundle\Model\AuditReaderInterface;
use Vivace\AdminBundle\Model\ModelManagerInterface;
use Vivace\AdminBundle\Translator\LabelTranslatorStrategyInterface;

/**
 * @phpstan-import-type VivaceAdminConfiguration from Configuration
 * @phpstan-import-type VivaceAdminAsset from Configuration
 */
final class VivaceAdminExtensionTest extends AbstractExtensionTestCase
{
    /**
     * @var array<string, mixed>
     *
     * @phpstan-var VivaceAdminConfiguration
     */
    private array $defaultConfiguration;

    protected function setUp(): void
    {
        parent::setUp();
        $this->container->setParameter('kernel.bundles', []);

        /** @phpstan-var VivaceAdminConfiguration $config */
        $config = (new Processor())->processConfiguration(new Configuration(), []);
        $this->defaultConfiguration = $config;
    }

    public function testHasCoreServicesAlias(): void
    {
        $this->load();

        self::assertContainerBuilderHasService(Pool::class);
        self::assertContainerBuilderHasService(FilterFactoryInterface::class);
        self::assertContainerBuilderHasService(BreadcrumbsBuilderInterface::class);
        self::assertContainerBuilderHasService(LabelTranslatorStrategyInterface::class);
        self::assertContainerBuilderHasService(AuditManagerInterface::class);
        self::assertContainerBuilderHasService(FilterPersisterInterface::class);
    }

    public function testHasServiceDefinitionForLockExtension(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load(['options' => ['lock_protection' => true]]);
        self::assertContainerBuilderHasService('vivace.admin.lock.extension');
    }

    public function testNotHasServiceDefinitionForLockExtension(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load(['options' => ['lock_protection' => false]]);
        self::assertContainerBuilderNotHasService('vivace.admin.lock.extension');
    }

    public function testLoadsExporterServiceDefinitionWhenExporterBundleIsRegistered(): void
    {
        $this->container->setParameter('kernel.bundles', ['VivaceExporterBundle' => 'whatever']);
        $this->load();
        self::assertContainerBuilderHasService(
            'vivace.admin.admin_exporter',
            AdminExporter::class
        );
    }

    public function testHasSecurityRoleParameters(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load();

        self::assertContainerBuilderHasParameter('vivace.admin.configuration.security.role_admin');
        self::assertContainerBuilderHasParameter('vivace.admin.configuration.security.role_super_admin');
    }

    public function testHasDefaultServiceParameters(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load();

        self::assertContainerBuilderHasParameter('vivace.admin.configuration.default_group');
        self::assertContainerBuilderHasParameter('vivace.admin.configuration.default_label_catalogue');
        self::assertContainerBuilderHasParameter('vivace.admin.configuration.default_translation_domain');
        self::assertContainerBuilderHasParameter('vivace.admin.configuration.default_icon');
        self::assertContainerBuilderHasParameter('vivace.admin.configuration.icon_prefixes', ['fa', 'fas', 'far', 'fab', 'fal', 'fad']);
        self::assertContainerBuilderHasParameter('vivace.admin.configuration.default_controller');
    }

    public function testIconPrefixesArePassedToTheIconRuntime(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load([
            'options' => [
                'icon_prefixes' => ['bi'],
            ],
        ]);

        self::assertContainerBuilderHasParameter('vivace.admin.configuration.icon_prefixes', ['bi']);
        self::assertContainerBuilderHasServiceDefinitionWithArgument(
            'vivace.admin.twig.icon_runtime',
            0,
            '%vivace.admin.configuration.icon_prefixes%'
        );
    }

    public function testExtraStylesheetsGetAdded(): void
    {
        $this->container->setParameter('kernel.bundles', []);

        $extraStylesheets = [
            'foo/bar.css',
            'bar/quux.css',
            ['path' => 'foo/bazz.css', 'package_name' => 'another_package'],
            ['path' => 'bar/asd.css', 'package_name' => null],
        ];

        $extraStylesheetsNormalized = [
            ['path' => 'foo/bar.css', 'package_name' => 'vivace_admin'],
            ['path' => 'bar/quux.css', 'package_name' => 'vivace_admin'],
            ['path' => 'foo/bazz.css', 'package_name' => 'another_package'],
            ['path' => 'bar/asd.css', 'package_name' => null],
        ];

        $this->load([
            'assets' => [
                'extra_stylesheets' => $extraStylesheets,
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $stylesheets = $options['stylesheets'];
        static::assertSame(
            array_merge($this->getDefaultStylesheets(), $extraStylesheetsNormalized),
            $stylesheets
        );
    }

    public function testRemoveStylesheetsGetRemoved(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $removeStylesheets = [
            'bundles/vivaceadmin/app.css',
            'bundles/vivaceadmin/admin-lte-skins/skin-black.min.css',
        ];
        $this->load([
            'assets' => [
                'remove_stylesheets' => $removeStylesheets,
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $stylesheets = $options['stylesheets'];
        static::assertIsArray($stylesheets);

        $expected = array_values(
            array_filter(
                $this->defaultConfiguration['assets']['stylesheets'],
                static fn (array $item) => !\in_array($item['path'], $removeStylesheets, true)
            )
        );

        static::assertSame($expected, $stylesheets);
    }

    public function testExtraJavascriptsGetAdded(): void
    {
        $this->container->setParameter('kernel.bundles', []);

        $extraJavascripts = [
            'foo/bar.js',
            'bar/quux.js',
            ['path' => 'foo/bazz.js', 'package_name' => 'another_package'],
            ['path' => 'bar/asd.js', 'package_name' => null],
        ];

        $extraJavascriptsNormalized = [
            ['path' => 'foo/bar.js', 'package_name' => 'vivace_admin'],
            ['path' => 'bar/quux.js', 'package_name' => 'vivace_admin'],
            ['path' => 'foo/bazz.js', 'package_name' => 'another_package'],
            ['path' => 'bar/asd.js', 'package_name' => null],
        ];

        $this->load([
            'assets' => [
                'extra_javascripts' => $extraJavascripts,
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $javascripts = $options['javascripts'];
        static::assertSame(
            [...$this->defaultConfiguration['assets']['javascripts'], ...$extraJavascriptsNormalized],
            $javascripts
        );
    }

    public function testRemoveJavascriptsGetRemoved(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $removeJavascripts = [
            'bundles/vivaceadmin/app.js',
        ];
        $this->load([
            'assets' => [
                'remove_javascripts' => $removeJavascripts,
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $javascripts = $options['javascripts'];
        static::assertIsArray($javascripts);

        $expected = array_values(
            array_filter(
                $this->defaultConfiguration['assets']['javascripts'],
                static fn (array $item) => !\in_array($item['path'], $removeJavascripts, true)
            )
        );

        static::assertSame($expected, $javascripts);
    }

    public function testAssetsCanBeAddedAndRemoved(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $extraStylesheets = [
            'foo/bar.css',
            'bar/quux.css',
            ['path' => 'foo/bazz.css', 'package_name' => 'another_package'],
            ['path' => 'bar/asd.css', 'package_name' => null],
        ];
        $extraStylesheetsNormalized = [
            ['path' => 'foo/bar.css', 'package_name' => 'vivace_admin'],
            ['path' => 'bar/quux.css', 'package_name' => 'vivace_admin'],
            ['path' => 'foo/bazz.css', 'package_name' => 'another_package'],
            ['path' => 'bar/asd.css', 'package_name' => null],
        ];
        $extraJavascripts = [
            'foo/bar.js',
            'bar/quux.js',
            ['path' => 'foo/bazz.js', 'package_name' => 'another_package'],
            ['path' => 'bar/asd.js', 'package_name' => null],
        ];
        $extraJavascriptsNormalized = [
            ['path' => 'foo/bar.js', 'package_name' => 'vivace_admin'],
            ['path' => 'bar/quux.js', 'package_name' => 'vivace_admin'],
            ['path' => 'foo/bazz.js', 'package_name' => 'another_package'],
            ['path' => 'bar/asd.js', 'package_name' => null],
        ];
        $removeStylesheets = [
            'bundles/vivaceadmin/app.css',
            'bundles/vivaceadmin/admin-lte-skins/skin-black.min.css',
        ];
        $removeJavascripts = [
            'bundles/vivaceadmin/app.js',
        ];
        $this->load([
            'assets' => [
                'extra_stylesheets' => $extraStylesheets,
                'remove_stylesheets' => $removeStylesheets,
                'extra_javascripts' => $extraJavascripts,
                'remove_javascripts' => $removeJavascripts,
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $stylesheets = $options['stylesheets'];

        static::assertSame(
            [
                ...array_filter(
                    $this->defaultConfiguration['assets']['stylesheets'],
                    static fn (array $item) => !\in_array($item['path'], $removeStylesheets, true)
                ),
                ...$extraStylesheetsNormalized,
            ],
            $stylesheets
        );

        $javascripts = $options['javascripts'];
        static::assertSame(
            [
                ...array_filter(
                    $this->defaultConfiguration['assets']['javascripts'],
                    static fn (array $item) => !\in_array($item['path'], $removeJavascripts, true)
                ),
                ...$extraJavascriptsNormalized,
            ],
            $javascripts
        );
    }

    public function testDefaultTemplates(): void
    {
        $this->load();

        static::assertSame([
            'user_block' => '@VivaceAdmin/Core/user_block.html.twig',
            'add_block' => '@VivaceAdmin/Core/add_block.html.twig',
            'layout' => '@VivaceAdmin/standard_layout.html.twig',
            'ajax' => '@VivaceAdmin/ajax_layout.html.twig',
            'dashboard' => '@VivaceAdmin/Core/dashboard.html.twig',
            'search' => '@VivaceAdmin/Core/search.html.twig',
            'list' => '@VivaceAdmin/CRUD/list.html.twig',
            'filter' => '@VivaceAdmin/Form/filter_admin_fields.html.twig',
            'show' => '@VivaceAdmin/CRUD/show.html.twig',
            'show_compare' => '@VivaceAdmin/CRUD/show_compare.html.twig',
            'edit' => '@VivaceAdmin/CRUD/edit.html.twig',
            'preview' => '@VivaceAdmin/CRUD/preview.html.twig',
            'history' => '@VivaceAdmin/CRUD/history.html.twig',
            'acl' => '@VivaceAdmin/CRUD/acl.html.twig',
            'history_revision_timestamp' => '@VivaceAdmin/CRUD/history_revision_timestamp.html.twig',
            'action' => '@VivaceAdmin/CRUD/action.html.twig',
            'select' => '@VivaceAdmin/CRUD/list__select.html.twig',
            'list_block' => '@VivaceAdmin/Block/block_admin_list.html.twig',
            'search_result_block' => '@VivaceAdmin/Block/block_search_result.html.twig',
            'short_object_description' => '@VivaceAdmin/Helper/short-object-description.html.twig',
            'delete' => '@VivaceAdmin/CRUD/delete.html.twig',
            'batch' => '@VivaceAdmin/CRUD/list__batch.html.twig',
            'batch_confirmation' => '@VivaceAdmin/CRUD/batch_confirmation.html.twig',
            'inner_list_row' => '@VivaceAdmin/CRUD/list_inner_row.html.twig',
            'outer_list_rows_mosaic' => '@VivaceAdmin/CRUD/list_outer_rows_mosaic.html.twig',
            'outer_list_rows_list' => '@VivaceAdmin/CRUD/list_outer_rows_list.html.twig',
            'outer_list_rows_tree' => '@VivaceAdmin/CRUD/list_outer_rows_tree.html.twig',
            'base_list_field' => '@VivaceAdmin/CRUD/base_list_field.html.twig',
            'pager_links' => '@VivaceAdmin/Pager/links.html.twig',
            'pager_results' => '@VivaceAdmin/Pager/results.html.twig',
            'tab_menu_template' => '@VivaceAdmin/Core/tab_menu_template.html.twig',
            'knp_menu_template' => '@VivaceAdmin/Menu/vivace_menu.html.twig',
            'action_create' => '@VivaceAdmin/CRUD/dashboard__action_create.html.twig',
            'button_acl' => '@VivaceAdmin/Button/acl_button.html.twig',
            'button_create' => '@VivaceAdmin/Button/create_button.html.twig',
            'button_edit' => '@VivaceAdmin/Button/edit_button.html.twig',
            'button_history' => '@VivaceAdmin/Button/history_button.html.twig',
            'button_list' => '@VivaceAdmin/Button/list_button.html.twig',
            'button_show' => '@VivaceAdmin/Button/show_button.html.twig',
            'form_theme' => [],
            'filter_theme' => [],
        ], $this->container->getParameter('vivace.admin.configuration.templates'));
    }

    public function testLoadIntlTemplate(): void
    {
        $bundles = $this->container->getParameter('kernel.bundles');
        static::assertIsArray($bundles);

        $this->container->setParameter('kernel.bundles', array_merge($bundles, ['SonataIntlBundle' => true]));
        $this->load();

        $templates = $this->container->getParameter('vivace.admin.configuration.templates');
        static::assertIsArray($templates);
        static::assertSame('@SonataIntl/CRUD/history_revision_timestamp.html.twig', $templates['history_revision_timestamp']);
    }

    public function testDefaultSkin(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load();

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $stylesheets = $options['stylesheets'];
        static::assertSame($this->getDefaultStylesheets(), $stylesheets);

        $skin = $options['skin'];
        static::assertSame('skin-black', $skin);
    }

    public function testSetSkin(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load([
            'options' => [
                'skin' => 'skin-blue',
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $stylesheets = $options['stylesheets'];
        static::assertSame($this->getDefaultStylesheets('skin-blue'), $stylesheets);

        $skin = $options['skin'];
        static::assertSame('skin-blue', $skin);
    }

    public function testSetDefaultSkin(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load([
            'options' => [
                'skin' => 'skin-black',
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $stylesheets = $options['stylesheets'];
        static::assertSame($this->getDefaultStylesheets(), $stylesheets);

        $skin = $options['skin'];
        static::assertSame('skin-black', $skin);
    }

    public function testSetNullSkin(): void
    {
        $this->container->setParameter('kernel.bundles', []);
        $this->load([
            'options' => [
                'skin' => null,
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $stylesheets = $options['stylesheets'];
        static::assertSame($this->defaultConfiguration['assets']['stylesheets'], $stylesheets);

        static::assertNull($options['skin']);
    }

    public function testSetInvalidSkin(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('The value "skin-invalid" is not allowed for path "vivace_admin.options.skin". Permissible values: "skin-black", "skin-black-light", "skin-blue", "skin-blue-light", "skin-green", "skin-green-light", "skin-purple", "skin-purple-light", "skin-red", "skin-red-light", "skin-yellow", "skin-yellow-light"');
        $this->container->setParameter('kernel.bundles', []);
        $this->load([
            'options' => [
                'skin' => 'skin-invalid',
            ],
        ]);
    }

    public function testAutoregisterAddingTagsToServices(): void
    {
        $this->load();

        $autoconfiguredInstancesOf = $this->container->getAutoconfiguredInstanceof();

        static::assertArrayHasKey(ModelManagerInterface::class, $autoconfiguredInstancesOf);
        static::assertTrue($autoconfiguredInstancesOf[ModelManagerInterface::class]->hasTag(ModelManagerCompilerPass::MANAGER_TAG));

        static::assertArrayHasKey(AuditReaderInterface::class, $autoconfiguredInstancesOf);
        static::assertTrue($autoconfiguredInstancesOf[AuditReaderInterface::class]->hasTag(AddAuditReadersCompilerPass::AUDIT_READER_TAG));
    }

    // NEXT_MAJOR: Remove this test.
    #[IgnoreDeprecations]
    public function testNotSettingTheSecurityHandlerIsDeprecated(): void
    {
        $this->expectUserDeprecationMessage(
            'Not setting the "vivace_admin.security.handler" option is deprecated since'
            .' vivace-project/admin-bundle 4.x. It falls back to "vivace.admin.security.handler.noop", which'
            .' grants every admin action to everybody passing the firewall, and will default to'
            .' "vivace.admin.security.handler.role" in 5.0. Set the option explicitly to keep the current behavior.'
        );

        $this->container->setParameter('kernel.bundles', []);
        $this->container->registerExtension(new VivaceAdminExtension());
        $this->container->loadFromExtension('vivace_admin', []);
        $this->compile();

        self::assertContainerBuilderHasAlias('vivace.admin.security.handler', 'vivace.admin.security.handler.noop');
    }

    public function testSecurityHandlerIsUsedWhenSet(): void
    {
        $this->load(['security' => ['handler' => 'vivace.admin.security.handler.role']]);

        self::assertContainerBuilderHasAlias('vivace.admin.security.handler', 'vivace.admin.security.handler.role');
    }

    protected function getContainerExtensions(): array
    {
        return [new VivaceAdminExtension()];
    }

    /**
     * NEXT_MAJOR: Remove this method, it only avoids the deprecation about the missing security handler.
     *
     * @return array<string, mixed>
     */
    protected function getMinimalConfiguration(): array
    {
        return ['security' => ['handler' => 'vivace.admin.security.handler.noop']];
    }

    /**
     * @return list<VivaceAdminAsset>
     */
    private function getDefaultStylesheets(?string $skin = 'skin-black'): array
    {
        $this->load([
            'options' => [
                'skin' => $skin,
            ],
        ]);

        $options = $this->container->getDefinition('vivace.admin.configuration')->getArgument(2);
        static::assertIsArray($options);

        $skin = $options['skin'];

        $defaultStylesheets = $this->defaultConfiguration['assets']['stylesheets'];
        $defaultStylesheets[] = [
            'path' => \sprintf(
                'bundles/vivaceadmin/admin-lte-skins/%s.min.css',
                $skin
            ),
            'package_name' => 'vivace_admin',
        ];

        return $defaultStylesheets;
    }
}
