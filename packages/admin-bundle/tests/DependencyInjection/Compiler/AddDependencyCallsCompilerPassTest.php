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
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use Symfony\Bundle\FrameworkBundle\Translation\Translator;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\Compiler\ResolveChildDefinitionsPass;
use Symfony\Component\DependencyInjection\Compiler\ResolveEnvPlaceholdersPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;
use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\DependencyInjection\Admin\TaggedAdminInterface;
use Vivace\AdminBundle\DependencyInjection\Compiler\AddDependencyCallsCompilerPass;
use Vivace\AdminBundle\DependencyInjection\VivaceAdminExtension;
use Vivace\AdminBundle\Tests\Fixtures\Controller\FooAdminController;

/**
 * @author Tiago Garcia
 */
#[CoversMethod(AddDependencyCallsCompilerPass::class, 'process')]
final class AddDependencyCallsCompilerPassTest extends AbstractCompilerPassTestCase
{
    // NEXT_MAJOR: Remove this constant, it only avoids the deprecation about the missing security handler.
    private const SECURITY_CONFIG = ['security' => ['handler' => 'vivace.admin.security.handler.noop']];

    private VivaceAdminExtension $extension;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension = new VivaceAdminExtension();
    }

    public function testTranslatorDisabled(): void
    {
        $this->setUpContainer();
        $this->container->removeAlias('translator');
        $this->container->removeDefinition('translator');
        $this->extension->load([$this->getConfig()], $this->container);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'The "translator" service is not yet enabled.
                It\'s required by VivaceAdmin to display all labels properly.
                To learn how to enable the translator service please visit:
                http://symfony.com/doc/current/translation.html#configuration
            '
        );

        $this->compile();
    }

    public function testProcessParsingFullValidConfig(): void
    {
        $this->setUpContainer();
        $this->extension->load([$this->getConfig()], $this->container);

        $this->compile();

        self::assertContainerBuilderHasParameter('vivace.admin.configuration.dashboard_groups');

        $dashboardGroupsSettings = $this->container->getParameter('vivace.admin.configuration.dashboard_groups');
        static::assertIsArray($dashboardGroupsSettings);

        static::assertArrayHasKey('vivace_group_one', $dashboardGroupsSettings);

        static::assertArrayHasKey('label', $dashboardGroupsSettings['vivace_group_one']);
        static::assertArrayHasKey('translation_domain', $dashboardGroupsSettings['vivace_group_one']);
        static::assertArrayHasKey('items', $dashboardGroupsSettings['vivace_group_one']);
        static::assertArrayHasKey('roles', $dashboardGroupsSettings['vivace_group_one']);
        static::assertSame('Group One Label', $dashboardGroupsSettings['vivace_group_one']['label']);
        static::assertSame('VivaceAdminBundle', $dashboardGroupsSettings['vivace_group_one']['translation_domain']);
        static::assertFalse($dashboardGroupsSettings['vivace_group_one']['on_top']);
        static::assertTrue($dashboardGroupsSettings['vivace_group_three']['on_top']);
        static::assertFalse($dashboardGroupsSettings['vivace_group_one']['keep_open']);
        static::assertIsArray($dashboardGroupsSettings['vivace_group_one']['items'][0]);
        static::assertArrayHasKey('admin', $dashboardGroupsSettings['vivace_group_one']['items'][0]);
        static::assertArrayHasKey('route_params', $dashboardGroupsSettings['vivace_group_one']['items'][0]);
        static::assertContains('vivace_post_admin', $dashboardGroupsSettings['vivace_group_one']['items'][0]);
        static::assertIsArray($dashboardGroupsSettings['vivace_group_one']['items'][1]);
        static::assertArrayHasKey('route', $dashboardGroupsSettings['vivace_group_one']['items'][1]);
        static::assertArrayHasKey('label', $dashboardGroupsSettings['vivace_group_one']['items'][1]);
        static::assertArrayHasKey('route_params', $dashboardGroupsSettings['vivace_group_one']['items'][1]);
        static::assertContains('blog_name', $dashboardGroupsSettings['vivace_group_one']['items'][1]);
        static::assertContains('Blog', $dashboardGroupsSettings['vivace_group_one']['items'][1]);
        static::assertSame('blog_name', $dashboardGroupsSettings['vivace_group_one']['items'][1]['route']);
        static::assertSame('Blog', $dashboardGroupsSettings['vivace_group_one']['items'][1]['label']);
        static::assertSame([], $dashboardGroupsSettings['vivace_group_one']['items'][1]['route_params']);
        static::assertIsArray($dashboardGroupsSettings['vivace_group_one']['items'][2]);
        static::assertArrayHasKey('route', $dashboardGroupsSettings['vivace_group_one']['items'][2]);
        static::assertArrayHasKey('label', $dashboardGroupsSettings['vivace_group_one']['items'][2]);
        static::assertArrayHasKey('route_params', $dashboardGroupsSettings['vivace_group_one']['items'][2]);
        static::assertContains('blog_article', $dashboardGroupsSettings['vivace_group_one']['items'][2]);
        static::assertContains('Article', $dashboardGroupsSettings['vivace_group_one']['items'][2]);
        static::assertSame('blog_article', $dashboardGroupsSettings['vivace_group_one']['items'][2]['route']);
        static::assertSame('Article', $dashboardGroupsSettings['vivace_group_one']['items'][2]['label']);
        static::assertSame(['articleId' => 3], $dashboardGroupsSettings['vivace_group_one']['items'][2]['route_params']);
        static::assertContains('ROLE_ONE', $dashboardGroupsSettings['vivace_group_one']['roles']);

        static::assertArrayHasKey('vivace_group_two', $dashboardGroupsSettings);
        static::assertArrayHasKey('provider', $dashboardGroupsSettings['vivace_group_two']);
        static::assertStringContainsString('my_menu', (string) $dashboardGroupsSettings['vivace_group_two']['provider']);

        static::assertArrayHasKey('vivace_group_five', $dashboardGroupsSettings);
        static::assertTrue($dashboardGroupsSettings['vivace_group_five']['keep_open']);
    }

    public function testProcessResultingConfig(): void
    {
        $this->setUpContainer();
        $this->extension->load([$this->getConfig()], $this->container);

        $this->compile();

        self::assertContainerBuilderHasService('vivace.admin.pool');
        self::assertContainerBuilderHasService('vivace_post_admin');
        self::assertContainerBuilderHasService('vivace_article_admin');
        self::assertContainerBuilderHasService('vivace_news_admin');

        $poolDefinition = $this->container->findDefinition('vivace.admin.pool');
        $adminServiceIds = $poolDefinition->getArgument(1);
        static::assertIsArray($adminServiceIds);
        $adminGroups = $poolDefinition->getArgument(2);
        static::assertIsArray($adminGroups);
        $adminClasses = $poolDefinition->getArgument(3);
        static::assertIsArray($adminClasses);

        static::assertContains('vivace_post_admin', $adminServiceIds);
        static::assertContains('vivace_article_admin', $adminServiceIds);
        static::assertContains('vivace_news_admin', $adminServiceIds);

        static::assertArrayHasKey('vivace_group_one', $adminGroups);
        static::assertArrayHasKey('label', $adminGroups['vivace_group_one']);
        static::assertArrayHasKey('translation_domain', $adminGroups['vivace_group_one']);
        static::assertArrayHasKey('items', $adminGroups['vivace_group_one']);
        static::assertArrayHasKey('roles', $adminGroups['vivace_group_one']);
        static::assertSame('Group One Label', $adminGroups['vivace_group_one']['label']);
        static::assertSame('VivaceAdminBundle', $adminGroups['vivace_group_one']['translation_domain']);
        static::assertFalse($adminGroups['vivace_group_one']['on_top']);
        static::assertTrue($adminGroups['vivace_group_three']['on_top']);
        static::assertFalse($adminGroups['vivace_group_one']['keep_open']);
        static::assertStringContainsString(
            'vivace_post_admin',
            (string) $adminGroups['vivace_group_one']['items'][0]['admin']
        );
        static::assertNotContains('vivace_article_admin', $adminGroups['vivace_group_one']['items']);
        static::assertContains('ROLE_ONE', $adminGroups['vivace_group_one']['roles']);

        static::assertArrayHasKey('vivace_group_two', $adminGroups);
        static::assertArrayHasKey('provider', $adminGroups['vivace_group_two']);
        static::assertStringContainsString('my_menu', (string) $adminGroups['vivace_group_two']['provider']);

        static::assertArrayHasKey('vivace_group_five', $adminGroups);
        static::assertTrue($adminGroups['vivace_group_five']['keep_open']);

        static::assertArrayHasKey(PostEntity::class, $adminClasses);
        static::assertContains('vivace_post_admin', $adminClasses[PostEntity::class]);
        static::assertArrayHasKey(ArticleEntity::class, $adminClasses);
        static::assertContains('vivace_article_admin', $adminClasses[ArticleEntity::class]);
        static::assertArrayHasKey(NewsEntity::class, $adminClasses);
        static::assertContains('vivace_news_admin', $adminClasses[NewsEntity::class]);

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_news_admin',
            'setRouteBuilder',
            ['vivace.admin.route.path_info']
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_news_admin',
            'setPagerType',
            ['simple']
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_news_admin',
            'setFormTheme',
            [['some_form_template.twig']]
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_news_admin',
            'setFilterTheme',
            [['some_filter_template.twig']]
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_news_admin',
            'setModelManager',
            [new Reference('my.model.manager')]
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_article_admin',
            'setPagerType',
            ['simple']
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_article_admin',
            'setFormTheme',
            [['custom_form_theme.twig']]
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_article_admin',
            'setFilterTheme',
            [['custom_filter_theme.twig']]
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_post_admin',
            'setPagerType',
            ['simple']
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_post_admin',
            'setFormTheme',
            [['some_form_template.twig']]
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_post_admin',
            'setFilterTheme',
            [['some_filter_template.twig']]
        );
    }

    public function testProcessSortAdmins(): void
    {
        $this->setUpContainer();

        $config = $this->getConfig();
        $config['options']['sort_admins'] = true;
        unset($config['dashboard']['groups']);

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->compile();

        $adminGroups = $this->container->findDefinition('vivace.admin.pool')->getArgument(2);
        static::assertIsArray($adminGroups);

        // use array_values to check groups position
        $adminGroups = array_values($adminGroups);
        $firstGroup = $adminGroups[0];

        static::assertSame('vivace_group_one', $firstGroup['label'], 'second group in configuration, first in list');
        static::assertSame('1 Entry', $firstGroup['items'][0]['label'], 'second entry for group in configuration, first in list');
    }

    public function testProcessItemIconFromTheTag(): void
    {
        $this->setUpContainer();
        $this->addAdminTagAttributes('vivace_post_admin', ['icon' => 'fas fa-folder', 'item_icon' => 'fas fa-pen']);

        $this->extension->load([self::SECURITY_CONFIG], $this->container);
        $this->compile();

        $group = $this->getAdminGroups()['vivace_group_one'];
        static::assertSame('fas fa-folder', $group['icon']);
        $items = array_column($group['items'], null, 'admin');
        static::assertSame('fas fa-pen', $items['vivace_post_admin']['icon']);
        static::assertArrayNotHasKey('icon', $items['vivace_article_admin']);
    }

    public function testProcessTagIconStaysTheIconOfTheGroup(): void
    {
        $this->setUpContainer();
        $this->addAdminTagAttributes('vivace_post_admin', ['icon' => 'fas fa-folder']);

        $this->extension->load([self::SECURITY_CONFIG], $this->container);
        $this->compile();

        $group = $this->getAdminGroups()['vivace_group_one'];
        static::assertSame('fas fa-folder', $group['icon']);
        foreach ($group['items'] as $item) {
            static::assertArrayNotHasKey('icon', $item);
        }
    }

    public function testProcessItemIconFromTheConfiguration(): void
    {
        $this->setUpContainer();

        $this->extension->load([self::SECURITY_CONFIG, [
            'dashboard' => [
                'groups' => [
                    'vivace_group_one' => [
                        'items' => [
                            ['admin' => 'vivace_post_admin', 'icon' => 'fas fa-pen'],
                            ['route' => 'blog_name', 'label' => 'Blog', 'icon' => 'fas fa-blog'],
                            'vivace_article_admin',
                        ],
                    ],
                ],
            ],
        ]], $this->container);
        $this->compile();

        $items = $this->getAdminGroups()['vivace_group_one']['items'];
        static::assertSame('fas fa-pen', $items[0]['icon']);
        static::assertSame('fas fa-blog', $items[1]['icon']);
        static::assertArrayNotHasKey('icon', $items[2]);
    }

    public function testProcessItemIconFromTheTagForAnAdminListedInTheConfiguration(): void
    {
        $this->setUpContainer();
        $this->addAdminTagAttributes('vivace_post_admin', ['item_icon' => 'fas fa-pen']);
        $this->addAdminTagAttributes('vivace_article_admin', ['item_icon' => 'fas fa-newspaper']);

        $this->extension->load([self::SECURITY_CONFIG, [
            'dashboard' => [
                'groups' => [
                    'vivace_group_one' => [
                        'items' => [
                            'vivace_post_admin',
                            ['admin' => 'vivace_article_admin', 'icon' => 'fas fa-file'],
                            'vivace_news_admin',
                        ],
                    ],
                ],
            ],
        ]], $this->container);
        $this->compile();

        $items = $this->getAdminGroups()['vivace_group_one']['items'];
        static::assertSame('fas fa-pen', $items[0]['icon'], 'the item_icon of the tag');
        static::assertSame('fas fa-file', $items[1]['icon'], 'the icon of the item wins over the tag');
        static::assertArrayNotHasKey('icon', $items[2], 'no item_icon in the tag');
    }

    public function testProcessGroupNameAsParameter(): void
    {
        $config = [
            'dashboard' => [
                'groups' => [
                    '%vivace.admin.parameter.groupname%' => [],
                ],
            ],
        ];

        $this->setUpContainer();
        $this->container->setParameter('vivace.admin.parameter.groupname', 'resolved_group_name');

        $this->allowToResolveParameters();

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);
        $this->compile();

        $adminGroups = $this->container->findDefinition('vivace.admin.pool')->getArgument(2);
        static::assertIsArray($adminGroups);
        static::assertArrayHasKey('resolved_group_name', $adminGroups);
        static::assertArrayNotHasKey('%vivace.admin.parameter.groupname%', $adminGroups);
    }

    public function testApplyTemplatesConfiguration(): void
    {
        $this->setUpContainer();

        $this->extension->load([$this->getConfig()], $this->container);

        $this->compile();

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_post_admin',
            'setLabel',
            [null]
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_post_admin',
            'setPagerType',
            ['simple']
        );

        $postAdminTemplates = $this->container->findDefinition('vivace_post_admin.template_registry')->getArgument(0);

        static::assertIsArray($postAdminTemplates);
        static::assertSame('@VivaceAdmin/Pager/simple_pager_results.html.twig', $postAdminTemplates['pager_results']);
        static::assertSame('@VivaceAdmin/Button/create_button.html.twig', $postAdminTemplates['button_create']);
    }

    public function testApplyShowMosaicButtonConfiguration(): void
    {
        $this->setUpContainer();

        $this->extension->load([$this->getConfig()], $this->container);

        $this->compile();

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_report_one_admin',
            'setListModes',
            [['list' => [
                'icon' => '<i class="fas fa-list fa-fw" aria-hidden="true"></i>',
                // NEXT_MAJOR: Remove the class part.
                'class' => 'fas fa-list fa-fw',
            ]]]
        );

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_report_two_admin',
            'setListModes',
            [TaggedAdminInterface::DEFAULT_LIST_MODES]
        );
    }

    public function testProcessMultipleOnTopOptions(): void
    {
        $this->setUpContainer();

        $config = $this->getConfig();
        static::assertArrayHasKey('vivace_group_four', $config['dashboard']['groups']);
        static::assertIsArray($config['dashboard']['groups']['vivace_group_four']['items']);

        $config['dashboard']['groups']['vivace_group_four']['items'][] = [
            'route' => 'blog_article',
            'label' => 'Article',
            'route_params' => ['articleId' => 3],
        ];

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('You can\'t use "on_top" option with multiple same name groups.');

        $this->compile();
    }

    public function testProcessMultipleOnTopOptionsAdditionalGroup(): void
    {
        $this->setUpContainer();

        $config = $this->getConfig();
        $config['dashboard']['groups']['vivace_group_five'] = [
            'label' => 'Group One Label',
            'translation_domain' => 'VivaceAdminBundle',
            'on_top' => true,
            'items' => [
                'vivace_post_admin',
                [
                    'route' => 'blog_name',
                    'label' => 'Blog',
                ],
                [
                    'route' => 'blog_article',
                    'label' => 'Article',
                    'route_params' => ['articleId' => 3],
                ],
            ],
            'roles' => ['ROLE_ONE'],
        ];

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('You can\'t use "on_top" option with multiple same name groups.');

        $this->compile();
    }

    public function testProcessMultipleOnTopOptionsInServiceDefinition(): void
    {
        $this->setUpContainer();

        $config = $this->getConfig();
        $config['dashboard']['groups'] = [];

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->container
            ->register('vivace_report_one_admin')
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ReportOne::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_report_group', 'manager_type' => 'orm', 'on_top' => true]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('You can\'t use "on_top" option with multiple same name groups.');

        $this->compile();
    }

    public function testProcessMultipleOnTopOptionsInServiceDefinition1(): void
    {
        $this->setUpContainer();

        $config = $this->getConfig();
        $config['dashboard']['groups'] = [];

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->container
            ->register('vivace_report_two_admin')
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ReportOne::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_report_group', 'manager_type' => 'orm', 'on_top' => false]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('You can\'t use "on_top" option with multiple same name groups.');

        $this->compile();
    }

    #[DoesNotPerformAssertions]
    public function testProcessMultipleOnTopOptionsInServiceDefinition2(): void
    {
        $this->setUpContainer();

        $config = $this->getConfig();
        $config['dashboard']['groups'] = [];

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->container
            ->register('vivace_document_one_admin')
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ReportOne::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_document_group', 'manager_type' => 'orm', 'on_top' => false]);
        $this->container
            ->register('vivace_document_two_admin')
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ReportOne::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_document_group', 'manager_type' => 'orm', 'on_top' => false]);

        try {
            $this->compile();
        } catch (\RuntimeException) {
            static::fail('An expected exception has been raised.');
        }
    }

    /**
     * NEXT_MAJOR: Remove this test.
     */
    #[IgnoreDeprecations]
    public function testProcessAbstractAdminServiceInServiceDefinition(): void
    {
        $this->setUpContainer();

        $config = $this->getConfig();
        $config['dashboard']['groups'] = [];

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->container
            ->register('vivace_abstract_post_admin')
            ->setArguments(['', PostEntity::class, ''])
            ->setAbstract(true);

        $adminDefinition = new ChildDefinition('vivace_abstract_post_admin');
        $adminDefinition
            ->setPublic(true)
            ->setClass(CustomAdmin::class)
            ->setArguments([0 => 'extra_argument_1'])
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['group' => 'vivace_post_one_group', 'manager_type' => 'orm']);

        $adminTwoDefinition = new ChildDefinition('vivace_abstract_post_admin');
        $adminTwoDefinition
            ->setPublic(true)
            ->setClass(CustomAdmin::class)
            ->setArguments([0 => 'extra_argument_2', 'index_0' => 'should_not_override'])
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['group' => 'vivace_post_two_group', 'manager_type' => 'orm']);

        $this->container->addDefinitions([
            'vivace_post_one_admin' => $adminDefinition,
            'vivace_post_two_admin' => $adminTwoDefinition,
        ]);

        $this->allowToResolveChildren();

        $this->compile();

        $pool = $this->container->findDefinition('vivace.admin.pool');
        $adminServiceIds = $pool->getArgument(1);

        static::assertIsArray($adminServiceIds);
        static::assertContains('vivace_post_one_admin', $adminServiceIds);
        static::assertContains('vivace_post_two_admin', $adminServiceIds);

        self::assertContainerBuilderHasService('vivace_post_one_admin');
        self::assertContainerBuilderHasService('vivace_post_two_admin');

        $definition = $this->container->findDefinition('vivace_post_one_admin');
        static::assertSame('vivace_post_one_admin', $definition->getArgument(0));
        static::assertSame(PostEntity::class, $definition->getArgument(1));
        static::assertSame('vivace.admin.controller.crud', $definition->getArgument(2));
        static::assertSame('extra_argument_1', $definition->getArgument(3));

        $definition = $this->container->findDefinition('vivace_post_two_admin');
        static::assertSame('vivace_post_two_admin', $definition->getArgument(0));
        static::assertSame(PostEntity::class, $definition->getArgument(1));
        static::assertSame('vivace.admin.controller.crud', $definition->getArgument(2));
        static::assertSame('extra_argument_2', $definition->getArgument(3));
    }

    public function testDefaultControllerCanBeChanged(): void
    {
        $this->setUpContainer();

        $config = $this->getConfig();
        $config['default_controller'] = FooAdminController::class;

        $this->container
            ->register('vivace_without_controller')
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ReportTwo::class, 'group' => 'vivace_report_two_group', 'manager_type' => 'orm']);

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->compile();

        self::assertContainerBuilderHasServiceDefinitionWithMethodCall(
            'vivace_without_controller',
            'setBaseControllerName',
            [FooAdminController::class]
        );
    }

    public function testMultipleDefaultAdmin(): void
    {
        $this->setUpContainer();
        $this->container
            ->register('vivace_post_admin_2')
            ->setClass(CustomAdmin::class)
            ->setPublic(true)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => PostEntity::class, 'controller' => 'vivace.admin.controller.crud', 'default' => true, 'group' => 'vivace_group_one', 'manager_type' => 'orm']);

        $config = $this->getConfig();

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('The class Vivace\AdminBundle\Tests\DependencyInjection\Compiler\PostEntity has two admins vivace_post_admin and vivace_post_admin_2 with the "default" attribute set to true. Only one is allowed.');

        $this->compile();
    }

    public function testProcessAdminItemPriorityDefinition(): void
    {
        $this->setUpContainer();

        foreach ($this->container->findTaggedServiceIds(TaggedAdminInterface::ADMIN_TAG) as $id => $_) {
            $this->container->removeDefinition($id);
        }

        $config = $this->getConfig();
        $config['dashboard']['groups'] = [];

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $priorities = [200, 100, 450, 3000, 620, 330];
        foreach ($priorities as $priority) {
            $this->container
                ->register('vivace_admin_'.$priority)
                ->setPublic(true)
                ->setClass(CustomAdmin::class)
                ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => NewsEntity::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_priority_1', 'label' => 'Entry', 'manager_type' => 'orm', 'priority' => $priority]);
        }

        $this->compile();

        rsort($priorities);
        $adminGroups = $this->container->findDefinition('vivace.admin.pool')->getArgument(2);
        static::assertCount(\count($priorities), $adminGroups['vivace_group_priority_1']['items']);
        foreach ($adminGroups['vivace_group_priority_1']['items'] as $item) {
            $priority = (string) array_shift($priorities);
            static::assertSame('vivace_admin_'.$priority, $item['admin']);
        }
    }

    public function testGroupOrderingWithAdminItemPriorityDefinition(): void
    {
        $this->setUpContainer();

        foreach ($this->container->findTaggedServiceIds(TaggedAdminInterface::ADMIN_TAG) as $id => $_) {
            $this->container->removeDefinition($id);
        }

        $config = $this->getConfig();
        $config['dashboard']['groups'] = [];

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);

        $this->container
            ->register('vivace_admin_1')
            ->setPublic(true)
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => NewsEntity::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_priority_1', 'label' => 'Entry', 'manager_type' => 'orm', 'priority' => 1000]);

        $this->container
            ->register('vivace_admin_2')
            ->setPublic(true)
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => NewsEntity::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_priority_3', 'label' => 'Entry', 'manager_type' => 'orm', 'priority' => 3000]);

        $this->container
            ->register('vivace_admin_3')
            ->setPublic(true)
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => NewsEntity::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_priority_2', 'label' => 'Entry', 'manager_type' => 'orm', 'priority' => 4000]);

        $this->compile();

        $adminGroups = $this->container->findDefinition('vivace.admin.pool')->getArgument(2);
        static::assertCount(3, $adminGroups);
        static::assertIsArray($adminGroups);
        static::assertSame(['vivace_group_priority_2', 'vivace_group_priority_3', 'vivace_group_priority_1'], array_keys($adminGroups));
    }

    public function testAdminCodeShouldBeInjectedToPool(): void
    {
        $this->setUpContainer();

        $this->container
            ->register('vivace_foo_admin')
            ->setClass(CustomAdmin::class)
            ->setPublic(true)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => FooEntity::class, 'code' => 'vivace_bar_admin', 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_one', 'manager_type' => 'test']);

        $this->container
            ->register('vivace_baz_admin')
            ->setClass(CustomAdmin::class)
            ->setPublic(true)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => BazEntity::class, 'default' => true, 'code' => 'vivace_qux_admin', 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_one', 'manager_type' => 'test']);

        $config = $this->getConfig();
        $config['options']['sort_admins'] = true;
        unset($config['dashboard']['groups']);

        $this->extension->load([self::SECURITY_CONFIG, $config], $this->container);
        $this->container->getDefinition('vivace.admin.pool')->setPublic(true);

        $this->compile();

        self::assertContainerBuilderHasService('vivace.admin.pool');

        $pool = $this->container->get('vivace.admin.pool');
        static::assertInstanceOf(Pool::class, $pool);

        $serviceCodes = $pool->getAdminServiceCodes();

        static::assertContains('vivace_bar_admin', $serviceCodes);
        static::assertNotContains('vivace_foo_admin', $serviceCodes);

        static::assertContains('vivace_qux_admin', $serviceCodes);
        static::assertNotContains('vivace_baz_admin', $serviceCodes);

        $classes = $pool->getAdminClasses();

        static::assertArrayHasKey(FooEntity::class, $classes);
        static::assertCount(1, $classes[FooEntity::class]);
        static::assertArrayHasKey(0, $classes[FooEntity::class]);
        static::assertSame('vivace_bar_admin', $classes[FooEntity::class][0]);

        static::assertArrayHasKey(BazEntity::class, $classes);
        static::assertCount(1, $classes[BazEntity::class]);
        static::assertArrayHasKey(Pool::DEFAULT_ADMIN_KEY, $classes[BazEntity::class]);
        static::assertSame('vivace_qux_admin', $classes[BazEntity::class][Pool::DEFAULT_ADMIN_KEY]);
    }

    /**
     * NEXT_MAJOR: Enable this test.
     */
    // public function testTaggingAdminClassMoreThanOnce(): void
    // {
    //    $this->setUpContainer();
    //
    //    $this->container
    //        ->register('vivace_foo_admin')
    //        ->setClass(CustomAdmin::class)
    //        ->setPublic(true)
    //        ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => PostEntity::class, 'code' => 'vivace_post_admin', 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_one', 'manager_type' => 'test'])
    //        ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ArticleEntity::class, 'code' => 'vivace_article_admin', 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_two', 'manager_type' => 'test']);
    //
    //    $this->extension->load([$this->getConfig()], $this->container);
    //
    //    $this->expectException(\RuntimeException::class);
    //    $this->expectExceptionMessage(
    //        'Found multiple vivace.admin tags in service vivace_foo_admin. Tagging a service with vivace.admin more
    //                than once is not supported. Consider defining multiple services with different vivace.admin tag
    //                parameters if this is really needed.'
    //    );
    //
    //    $this->compile();
    // }

    /**
     * @return array<string, mixed>
     *
     * @phpstan-return array{
     *     security: array{handler: string},
     *     dashboard: array{groups: array<string, array<string, mixed>>},
     *     default_admin_services: array{pager_type: string},
     *     templates: array{filter_theme: list<string>, form_theme: list<string>},
     * }
     */
    protected function getConfig(): array
    {
        return [
            ...self::SECURITY_CONFIG,
            'dashboard' => [
                'groups' => [
                    'vivace_group_one' => [
                        'label' => 'Group One Label',
                        'translation_domain' => 'VivaceAdminBundle',
                        'items' => [
                            'vivace_post_admin',
                            [
                                'route' => 'blog_name',
                                'label' => 'Blog',
                            ],
                            [
                                'route' => 'blog_article',
                                'label' => 'Article',
                                'route_params' => ['articleId' => 3],
                            ],
                        ],
                        'roles' => ['ROLE_ONE'],
                    ],
                    'vivace_group_two' => [
                        'provider' => 'my_menu',
                    ],
                    'vivace_group_three' => [
                        'on_top' => true,
                    ],
                    'vivace_group_four' => [
                        'on_top' => true,
                        'label' => 'Group Four Label',
                        'translation_domain' => 'VivaceAdminBundle',
                        'items' => [
                            'vivace_post_admin',
                        ],
                    ],
                    'vivace_group_five' => [
                        'keep_open' => true,
                    ],
                ],
            ],
            'templates' => [
                'form_theme' => ['some_form_template.twig'],
                'filter_theme' => ['some_filter_template.twig'],
            ],
            'default_admin_services' => [
                'pager_type' => 'simple',
            ],
        ];
    }

    protected function registerCompilerPass(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new AddDependencyCallsCompilerPass());
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function addAdminTagAttributes(string $id, array $attributes): void
    {
        $definition = $this->container->getDefinition($id);
        $tags = $definition->getTag(TaggedAdminInterface::ADMIN_TAG);
        $definition->clearTag(TaggedAdminInterface::ADMIN_TAG);
        $definition->addTag(TaggedAdminInterface::ADMIN_TAG, $attributes + $tags[0]);
    }

    /**
     * @return array<string, array{icon: string, items: list<array<string, mixed>>}>
     */
    private function getAdminGroups(): array
    {
        $groups = $this->container->findDefinition('vivace.admin.pool')->getArgument(2);
        static::assertIsArray($groups);

        return $groups;
    }

    private function setUpContainer(): void
    {
        $this->container->setParameter('kernel.bundles', [
            'KnpMenuBundle' => true,
        ]);
        $this->container->setParameter('kernel.cache_dir', '/tmp');
        $this->container->setParameter('kernel.debug', true);

        // Add admin definition's
        $this->container
            ->register('vivace_news_admin')
            ->setPublic(true)
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => NewsEntity::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_two', 'label' => '5 Entry', 'manager_type' => 'orm'])
            ->addMethodCall('setModelManager', [new Reference('my.model.manager')]);
        $this->container
            ->register('vivace_post_admin')
            ->setClass(CustomAdmin::class)
            ->setPublic(true)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => PostEntity::class, 'controller' => 'vivace.admin.controller.crud', 'default' => true, 'group' => 'vivace_group_one', 'manager_type' => 'orm']);
        $this->container
            ->register('vivace_article_admin')
            ->setPublic(true)
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ArticleEntity::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_group_one', 'label' => '1 Entry', 'manager_type' => 'doctrine_mongodb'])
            ->addMethodCall('setFormTheme', [['custom_form_theme.twig']])
            ->addMethodCall('setFilterTheme', [['custom_filter_theme.twig']]);
        $this->container
            ->register('vivace_report_admin')
            ->setPublic(true)
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => Report::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_report_group', 'manager_type' => 'orm', 'on_top' => true]);
        $this->container
            ->register('vivace_report_one_admin')
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ReportOne::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_report_one_group', 'manager_type' => 'orm', 'show_mosaic_button' => false]);
        $this->container
            ->register('vivace_report_two_admin')
            ->setClass(CustomAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG, ['model_class' => ReportTwo::class, 'controller' => 'vivace.admin.controller.crud', 'group' => 'vivace_report_two_group', 'manager_type' => 'orm', 'show_mosaic_button' => true]);

        // translator
        $this->container
            ->register('translator.default')
            ->setClass(Translator::class);
        $this->container->setAlias('translator', 'translator.default');
    }

    private function allowToResolveChildren(): void
    {
        $this->container->addCompilerPass(new ResolveChildDefinitionsPass());
    }

    private function allowToResolveParameters(): void
    {
        $this->container->setParameter('kernel.project_dir', '/tmp');
        $this->container->addCompilerPass(new ResolveEnvPlaceholdersPass(), PassConfig::TYPE_AFTER_REMOVING, -1000);
    }
}

/** @phpstan-extends AbstractAdmin<object> */
final class CustomAdmin extends AbstractAdmin
{
}

final class Report
{
}
final class ReportOne
{
}
final class ReportTwo
{
}
final class NewsEntity
{
}
final class PostEntity
{
}
final class ArticleEntity
{
}
final class FooEntity
{
}
final class BazEntity
{
}
