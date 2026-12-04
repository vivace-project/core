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

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Vivace\AdminBundle\Twig\BreadcrumbsRuntime;
use Vivace\AdminBundle\Twig\CanonicalizeRuntime;
use Vivace\AdminBundle\Twig\Extension\BreadcrumbsExtension;
use Vivace\AdminBundle\Twig\Extension\CanonicalizeExtension;
use Vivace\AdminBundle\Twig\Extension\GroupExtension;
use Vivace\AdminBundle\Twig\Extension\IconExtension;
use Vivace\AdminBundle\Twig\Extension\RenderElementExtension;
use Vivace\AdminBundle\Twig\Extension\SecurityExtension;
use Vivace\AdminBundle\Twig\Extension\TemplateRegistryExtension;
use Vivace\AdminBundle\Twig\Extension\VivaceAdminExtension;
use Vivace\AdminBundle\Twig\Extension\XEditableExtension;
use Vivace\AdminBundle\Twig\GroupRuntime;
use Vivace\AdminBundle\Twig\IconRuntime;
use Vivace\AdminBundle\Twig\RenderElementRuntime;
use Vivace\AdminBundle\Twig\SecurityRuntime;
use Vivace\AdminBundle\Twig\TemplateRegistryRuntime;
use Vivace\AdminBundle\Twig\VivaceAdminRuntime;
use Vivace\AdminBundle\Twig\XEditableRuntime;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->parameters()

        ->set('vivace.admin.twig.extension.x_editable_type_mapping', XEditableRuntime::FIELD_DESCRIPTION_MAPPING);

    $containerConfigurator->services()

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.vivace_admin_extension', VivaceAdminExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.vivace_admin_runtime'),
            ])

        // NEXT_MAJOR: Remove the alias.
        ->alias('vivace.admin.twig.extension', 'vivace.admin.twig.vivace_admin_extension')
        ->deprecate(
            'vivace-project/admin-bundle',
            '4.7',
            'The "%alias_id%" alias is deprecated since vivace-project/admin-bundle 4.7 and will be removed in 5.0.'
        )

        ->set('vivace.admin.twig.vivace_admin_runtime', VivaceAdminRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('vivace.admin.pool'),
            ])

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.template_registry_extension', TemplateRegistryExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.template_registry_runtime'),
            ])

        // NEXT_MAJOR: Remove the alias.
        ->alias('vivace.templates.twig.extension', 'vivace.admin.twig.template_registry_extension')
        ->deprecate(
            'vivace-project/admin-bundle',
            '4.7',
            'The "%alias_id%" alias is deprecated since vivace-project/admin-bundle 4.7 and will be removed in 5.0.'
        )

        ->set('vivace.admin.twig.template_registry_runtime', TemplateRegistryRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('vivace.admin.global_template_registry'),
                service('vivace.admin.pool'),
            ])

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.group_extension', GroupExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.group_runtime'),
            ])

        // NEXT_MAJOR: Remove the alias.
        ->alias('vivace.admin.group.extension', 'vivace.admin.twig.group_extension')
        ->deprecate(
            'vivace-project/admin-bundle',
            '4.7',
            'The "%alias_id%" alias is deprecated since vivace-project/admin-bundle 4.7 and will be removed in 5.0.'
        )

        ->set('vivace.admin.twig.group_runtime', GroupRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('vivace.admin.pool'),
            ])

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.icon_extension', IconExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.icon_runtime'),
            ])

        ->set('vivace.admin.twig.icon_runtime', IconRuntime::class)
            ->tag('twig.runtime')
            ->args([
                param('vivace.admin.configuration.icon_prefixes'),
            ])

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.security_extension', SecurityExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.security_runtime'),
            ])

        // NEXT_MAJOR: Remove the alias.
        ->alias('vivace.security.twig.extension', 'vivace.admin.twig.security_extension')
        ->deprecate(
            'vivace-project/admin-bundle',
            '4.7',
            'The "%alias_id%" alias is deprecated since vivace-project/admin-bundle 4.7 and will be removed in 5.0.'
        )

        ->set('vivace.admin.twig.security_runtime', SecurityRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('security.authorization_checker'),
            ])

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.canonicalize_extension', CanonicalizeExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.canonicalize_runtime'),
            ])

        // NEXT_MAJOR: Remove the alias.
        ->alias('vivace.canonicalize.twig.extension', 'vivace.admin.twig.canonicalize_extension')
        ->deprecate(
            'vivace-project/admin-bundle',
            '4.7',
            'The "%alias_id%" alias is deprecated since vivace-project/admin-bundle 4.7 and will be removed in 5.0.'
        )

        ->set('vivace.admin.twig.canonicalize_runtime', CanonicalizeRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('request_stack'),
            ])

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.xeditable_extension', XEditableExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.xeditable_runtime'),
            ])

        // NEXT_MAJOR: Remove the alias.
        ->alias('vivace.xeditable.twig.extension', 'vivace.admin.twig.xeditable_extension')
        ->deprecate(
            'vivace-project/admin-bundle',
            '4.7',
            'The "%alias_id%" alias is deprecated since vivace-project/admin-bundle 4.7 and will be removed in 5.0.'
        )

        ->set('vivace.admin.twig.xeditable_runtime', XEditableRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('translator'),
                '%vivace.admin.twig.extension.x_editable_type_mapping%',
            ])

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.render_element_extension', RenderElementExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.render_element_runtime'),
            ])

        // NEXT_MAJOR: Remove the alias.
        ->alias('vivace.render_element.twig.extension', 'vivace.admin.twig.render_element_extension')
        ->deprecate(
            'vivace-project/admin-bundle',
            '4.7',
            'The "%alias_id%" alias is deprecated since vivace-project/admin-bundle 4.7 and will be removed in 5.0.'
        )

        ->set('vivace.admin.twig.render_element_runtime', RenderElementRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('property_accessor'),
            ])

        // NEXT_MAJOR: Remove the `args()` call.
        ->set('vivace.admin.twig.breadcrumbs_extension', BreadcrumbsExtension::class)
            ->tag('twig.extension')
            ->args([
                service('vivace.admin.twig.breadcrumbs_runtime'),
            ])

        ->set('vivace.admin.twig.breadcrumbs_runtime', BreadcrumbsRuntime::class)
            ->tag('twig.runtime')
            ->args([
                service('vivace.admin.breadcrumbs_builder'),
            ]);
};
