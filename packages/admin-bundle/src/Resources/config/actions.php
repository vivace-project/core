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

use Vivace\AdminBundle\Action\AppendFormFieldElementAction;
use Vivace\AdminBundle\Action\DashboardAction;
use Vivace\AdminBundle\Action\GetShortObjectDescriptionAction;
use Vivace\AdminBundle\Action\RetrieveAutocompleteItemsAction;
use Vivace\AdminBundle\Action\RetrieveFormFieldElementAction;
use Vivace\AdminBundle\Action\SearchAction;
use Vivace\AdminBundle\Action\SetObjectFieldValueAction;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.action.dashboard', DashboardAction::class)
            ->public()
            ->args([
                param('vivace.admin.configuration.dashboard_blocks'),
                service('vivace.admin.global_template_registry'),
                service('twig'),
            ])

        ->set('vivace.admin.action.search', SearchAction::class)
            ->public()
            ->args([
                service('vivace.admin.pool'),
                service('vivace.admin.global_template_registry'),
                service('twig'),
            ])

        ->set('vivace.admin.action.append_form_field_element', AppendFormFieldElementAction::class)
            ->public()
            ->args([
                service('twig'),
                service('vivace.admin.request.fetcher'),
                service('vivace.admin.helper'),
            ])

        ->set('vivace.admin.action.retrieve_form_field_element', RetrieveFormFieldElementAction::class)
            ->public()
            ->args([
                service('twig'),
                service('vivace.admin.request.fetcher'),
                service('vivace.admin.helper'),
            ])

        ->set('vivace.admin.action.get_short_object_description', GetShortObjectDescriptionAction::class)
            ->public()
            ->args([
                service('twig'),
                service('vivace.admin.request.fetcher'),
                service('request_stack'),
            ])

        ->set('vivace.admin.action.set_object_field_value', SetObjectFieldValueAction::class)
            ->public()
            ->args([
                service('twig'),
                service('vivace.admin.request.fetcher'),
                service('validator'),
                service('vivace.admin.form.data_transformer_resolver'),
                service('property_accessor'),
                service('vivace.admin.twig.render_element_runtime'),
            ])

        ->set('vivace.admin.action.retrieve_autocomplete_items', RetrieveAutocompleteItemsAction::class)
            ->public()
            ->args([
                service('vivace.admin.request.fetcher'),
            ]);
};
