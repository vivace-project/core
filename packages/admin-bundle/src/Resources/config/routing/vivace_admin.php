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

use Symfony\Bundle\FrameworkBundle\Controller\RedirectController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Symfony\Component\Routing\Loader\XmlFileLoader;

return static function (RoutingConfigurator $routes) {
    foreach (debug_backtrace() as $trace) {
        /* @phpstan-ignore class.notFound */
        if (isset($trace['object']) && $trace['object'] instanceof XmlFileLoader && 'doImport' === $trace['function'] && isset($trace['args'])) {
            $realpath = realpath($trace['args'][3]);

            if (false !== $realpath && __DIR__ === dirname($realpath)) {
                @trigger_error(
                    'The "vivace_admin.xml" routing configuration is deprecated since vivace-project/admin-bundle 4.39'
                    .' and will throw an error in 5.0. Import "vivace_admin.php" instead.',
                    \E_USER_DEPRECATED
                );

                break;
            }
        }
    }

    $routes->add('vivace_admin_redirect', '/')
        ->controller([RedirectController::class, 'redirectAction'])
        ->defaults([
            'route' => 'vivace_admin_dashboard',
            'permanent' => true,
        ]);

    $routes->add('vivace_admin_dashboard', '/dashboard')
        ->controller('vivace.admin.action.dashboard');

    $routes->add('vivace_admin_retrieve_form_element', '/core/get-form-field-element')
        ->controller('vivace.admin.action.retrieve_form_field_element');

    $routes->add('vivace_admin_append_form_element', '/core/append-form-field-element')
        ->controller('vivace.admin.action.append_form_field_element');

    $routes->add('vivace_admin_short_object_information', '/core/get-short-object-description.{_format}')
        ->controller('vivace.admin.action.get_short_object_description')
        ->defaults(['_format' => 'html'])
        ->requirements(['_format' => 'html|json']);

    $routes->add('vivace_admin_set_object_field_value', '/core/set-object-field-value')
        ->controller('vivace.admin.action.set_object_field_value');

    $routes->add('vivace_admin_search', '/search')
        ->controller('vivace.admin.action.search');

    $routes->add('vivace_admin_retrieve_autocomplete_items', '/core/get-autocomplete-items')
        ->controller('vivace.admin.action.retrieve_autocomplete_items');
};
