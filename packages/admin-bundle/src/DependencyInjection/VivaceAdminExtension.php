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

namespace Vivace\AdminBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType as SymfonyChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType as SymfonyDateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType as SymfonyDateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType as SymfonyEmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType as SymfonyIntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType as SymfonyTextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType as SymfonyTextType;
use Symfony\Component\Security\Acl\Model\ObjectIdentityInterface;
use Vivace\AdminBundle\DependencyInjection\Compiler\AddAuditReadersCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\ModelManagerCompilerPass;
use Vivace\AdminBundle\Model\AuditReaderInterface;
use Vivace\AdminBundle\Model\ModelManagerInterface;
use Vivace\AdminBundle\Util\AdminAclUserManagerInterface;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 * @author Michael Williams <michael.williams@funsational.com>
 *
 * @phpstan-import-type VivaceAdminConfiguration from Configuration
 * @phpstan-import-type VivaceAdminAsset from Configuration
 */
final class VivaceAdminExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $bundles = $container->getParameter('kernel.bundles');
        \assert(\is_array($bundles));

        if (isset($bundles['SonataUserBundle'])) {
            // integrate the SonataUserBundle if the bundle exists
            array_unshift($configs, [
                'templates' => [
                    'user_block' => '@SonataUser/Admin/Core/user_block.html.twig',
                ],
            ]);
        }

        if (isset($bundles['SonataIntlBundle'])) {
            // integrate the SonataIntlBundle if the bundle exists
            array_unshift($configs, [
                'templates' => [
                    'history_revision_timestamp' => '@SonataIntl/CRUD/history_revision_timestamp.html.twig',
                ],
            ]);
        }

        $loader = new PhpFileLoader($container, new FileLocator(__DIR__.'/../Resources/config'));
        $loader->load('actions.php');
        $loader->load('block.php');
        $loader->load('commands.php');
        $loader->load('core.php');
        $loader->load('event_listener.php');
        $loader->load('form_types.php');
        $loader->load('menu.php');
        $loader->load('route.php');
        $loader->load('twig.php');

        if (isset($bundles['MakerBundle'])) {
            $loader->load('makers.php');
        }

        if (isset($bundles['VivaceExporterBundle'])) {
            $loader->load('exporter.php');
        }

        $configuration = $this->getConfiguration($configs, $container);
        \assert(null !== $configuration);

        /** @phpstan-var VivaceAdminConfiguration $config */
        $config = $this->processConfiguration($configuration, $configs);

        $javascript = $this->buildJavascripts($config);

        if (null !== $config['options']['skin']) {
            $config['assets']['stylesheets'][] = [
                'path' => \sprintf(
                    'bundles/vivaceadmin/admin-lte-skins/%s.min.css',
                    $config['options']['skin']
                ),
                'package_name' => 'vivace_admin',
            ];
        }

        $stylesheet = $this->buildStylesheets($config);

        $config['options']['javascripts'] = $javascript;
        $config['options']['stylesheets'] = $stylesheet;
        $config['options']['role_admin'] = $config['security']['role_admin'];
        $config['options']['role_super_admin'] = $config['security']['role_super_admin'];
        $config['options']['search'] = $config['search'];

        $vivaceConfiguration = $container->getDefinition('vivace.admin.configuration');
        $vivaceConfiguration->replaceArgument(0, $config['title']);
        $vivaceConfiguration->replaceArgument(1, $config['title_logo']);
        $vivaceConfiguration->replaceArgument(2, $config['options']);

        if (false === $config['options']['lock_protection']) {
            $container->removeDefinition('vivace.admin.lock.extension');
        }

        $container->setParameter('vivace.admin.configuration.global_search.empty_boxes', $config['global_search']['empty_boxes']);
        $container->setParameter('vivace.admin.configuration.global_search.admin_route', $config['global_search']['admin_route']);
        $container->setParameter('vivace.admin.configuration.templates', $config['templates']);
        $container->setParameter('vivace.admin.configuration.default_admin_services', $config['default_admin_services']);
        $container->setParameter('vivace.admin.configuration.default_controller', $config['default_controller']);
        $container->setParameter('vivace.admin.configuration.dashboard_groups', $config['dashboard']['groups']);
        $container->setParameter('vivace.admin.configuration.dashboard_blocks', $config['dashboard']['blocks']);
        $container->setParameter('vivace.admin.configuration.sort_admins', $config['options']['sort_admins']);
        $container->setParameter(
            'vivace.admin.configuration.mosaic_background',
            $config['options']['mosaic_background']
        );
        $container->setParameter('vivace.admin.configuration.default_group', $config['options']['default_group']);
        // NEXT_MAJOR: Remove the following line.
        $container->setParameter('vivace.admin.configuration.default_label_catalogue', $config['options']['default_label_catalogue']);
        $container->setParameter('vivace.admin.configuration.default_translation_domain', $config['options']['default_translation_domain']);
        $container->setParameter('vivace.admin.configuration.default_icon', $config['options']['default_icon']);
        $container->setParameter('vivace.admin.configuration.icon_prefixes', $config['options']['icon_prefixes']);
        $container->setParameter('vivace.admin.configuration.breadcrumbs', $config['breadcrumbs']);

        if (null !== $config['security']['acl_user_manager']) {
            $container->setAlias('vivace.admin.security.acl_user_manager', $config['security']['acl_user_manager']);
            $container->setAlias(AdminAclUserManagerInterface::class, 'vivace.admin.security.acl_user_manager');
        }

        // NEXT_MAJOR: Remove this block, the default value of the option will be used instead.
        if (null === $config['security']['handler']) {
            @trigger_error(
                'Not setting the "vivace_admin.security.handler" option is deprecated since'
                .' vivace-project/admin-bundle 4.x. It falls back to "vivace.admin.security.handler.noop", which'
                .' grants every admin action to everybody passing the firewall, and will default to'
                .' "vivace.admin.security.handler.role" in 5.0. Set the option explicitly to keep the current behavior.',
                \E_USER_DEPRECATED
            );

            $config['security']['handler'] = 'vivace.admin.security.handler.noop';
        }

        $container->setAlias('vivace.admin.security.handler', $config['security']['handler']);

        switch ($config['security']['handler']) {
            case 'vivace.admin.security.handler.role':
                if (0 === \count($config['security']['information'])) {
                    $config['security']['information'] = [
                        'EDIT' => ['EDIT'],
                        'LIST' => ['LIST'],
                        'CREATE' => ['CREATE'],
                        'VIEW' => ['VIEW'],
                        'DELETE' => ['DELETE'],
                        'EXPORT' => ['EXPORT'],
                        'ALL' => ['ALL'],
                    ];
                }

                break;
            case 'vivace.admin.security.handler.acl':
                if (!isset($bundles['AclBundle'])) {
                    throw new \RuntimeException(
                        'The "symfony/acl-bundle" is needed to use ACL as security handler.'
                        .' You MUST install and enable the "symfony/acl-bundle" bundle.'
                    );
                }

                if (0 === \count($config['security']['information'])) {
                    $config['security']['information'] = [
                        'GUEST' => ['VIEW', 'LIST'],
                        'STAFF' => ['EDIT', 'LIST', 'CREATE'],
                        'EDITOR' => ['OPERATOR', 'EXPORT'],
                        'ADMIN' => ['MASTER'],
                    ];
                }

                break;
        }

        $container->setParameter('vivace.admin.configuration.security.role_admin', $config['security']['role_admin']);
        $container->setParameter('vivace.admin.configuration.security.role_super_admin', $config['security']['role_super_admin']);
        $container->setParameter('vivace.admin.configuration.security.information', $config['security']['information']);
        $container->setParameter('vivace.admin.configuration.security.admin_permissions', $config['security']['admin_permissions']);
        $container->setParameter('vivace.admin.configuration.security.object_permissions', $config['security']['object_permissions']);

        $loader->load('security.php');

        if (interface_exists(ObjectIdentityInterface::class)) {
            // only load this in case the optional symfony/security-acl package is installed
            $loader->load('acl.php');
        }

        $container->setParameter('vivace.admin.extension.map', $config['extensions']);

        /*
         * This is a work in progress, so for now it is hardcoded
         */
        $classes = [
            SymfonyChoiceType::class => '',
            SymfonyDateType::class => 'vivace-medium-date',
            SymfonyDateTimeType::class => 'vivace-medium-date',
            SymfonyEmailType::class => '',
            SymfonyIntegerType::class => '',
            SymfonyTextareaType::class => '',
            SymfonyTextType::class => '',
        ];

        $container->getDefinition('vivace.admin.form.extension.field')
            ->replaceArgument(0, $classes)
            ->replaceArgument(1, $config['options']);

        // remove non-Mopa compatibility layer
        if (isset($bundles['MopaBootstrapBundle'])) {
            $container->removeDefinition('vivace.admin.form.extension.field.mopa');
        }

        // set filter persistence
        $container->setParameter('vivace.admin.configuration.filters.persist', $config['persist_filters']);
        $container->setParameter('vivace.admin.configuration.filters.persister', $config['filter_persister']);

        $container->setParameter('vivace.admin.configuration.show.mosaic.button', $config['show_mosaic_button']);

        $this->replacePropertyAccessor($container);

        $container
            ->registerForAutoconfiguration(ModelManagerInterface::class)
            ->addTag(ModelManagerCompilerPass::MANAGER_TAG);

        $container
            ->registerForAutoconfiguration(AuditReaderInterface::class)
            ->addTag(AddAuditReadersCompilerPass::AUDIT_READER_TAG);
    }

    public function getNamespace(): string
    {
        return 'https://vivace-project.org/schema/dic/admin';
    }

    /**
     * @param array<string, mixed> $config
     *
     * @return VivaceAdminAsset[]
     *
     * @phpstan-param VivaceAdminConfiguration $config
     */
    private function buildStylesheets(array $config): array
    {
        return $this->mergeArray(
            $config['assets']['stylesheets'],
            $config['assets']['extra_stylesheets'],
            $config['assets']['remove_stylesheets']
        );
    }

    /**
     * @param array<string, mixed> $config
     *
     * @return VivaceAdminAsset[]
     *
     * @phpstan-param VivaceAdminConfiguration $config
     */
    private function buildJavascripts(array $config): array
    {
        return $this->mergeArray(
            $config['assets']['javascripts'],
            $config['assets']['extra_javascripts'],
            $config['assets']['remove_javascripts']
        );
    }

    /**
     * @param array<int, VivaceAdminAsset> $array
     * @param array<int, VivaceAdminAsset> $addArray
     * @param array<int, VivaceAdminAsset> $removeArray
     *
     * @return array<int, VivaceAdminAsset>
     */
    private function mergeArray(array $array, array $addArray, array $removeArray = []): array
    {
        foreach ($addArray as $toAdd) {
            $array[] = $toAdd;
        }
        foreach ($removeArray as $toRemove) {
            foreach ($array as $i => $item) {
                if (
                    $item['path'] === $toRemove['path']
                    && $item['package_name'] === $toRemove['package_name']
                ) {
                    array_splice($array, $i, 1);
                    break;
                }
            }
        }

        return $array;
    }

    private function replacePropertyAccessor(ContainerBuilder $container): void
    {
        if (!$container->has('form.property_accessor')) {
            return;
        }

        $pool = $container->getDefinition('vivace.admin.pool');
        $pool->replaceArgument(4, new Reference('form.property_accessor'));

        $modelChoice = $container->getDefinition('vivace.admin.form.type.model_choice');
        $modelChoice->replaceArgument(0, new Reference('form.property_accessor'));
    }
}
