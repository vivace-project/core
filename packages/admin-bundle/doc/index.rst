VivaceAdminBundle
=================

VivaceAdminBundle builds administration interfaces for the models of your
Symfony application. You describe each model in an admin class: which fields
the list, the filters, the forms and the detail page show. The bundle provides
the pages, the routes, the menu and the dashboard: lists with filters, sorting,
pagination, batch actions and export, forms to create and edit objects, a show
page, a global search and access control with roles or ACL.

The bundle does not talk to a database itself. A storage bundle connects it to
your persistence layer: ``vivace-project/admin-orm-bundle`` integrates the
Doctrine ORM.

Table of Contents
-----------------

Getting Started
~~~~~~~~~~~~~~~

* :doc:`Installation </getting_started/installation>` (configuration, routes,
  security, assets, the empty dashboard)
* :doc:`Creating an Admin </getting_started/creating_an_admin>` (admin classes,
  the ``vivace.admin`` service tag, autoconfiguration)
* :doc:`The Form View </getting_started/the_form_view>` (form fields, related
  models, groups and tabs, the string representation of objects)
* :doc:`The List View </getting_started/the_list_view>` (list fields,
  identifier fields, related models, filters)
* :doc:`The Show View </getting_started/the_show_view>` (show fields, groups
  and tabs)

Reference
~~~~~~~~~

* :doc:`Configuration </reference/configuration>` (security handler, full
  configuration reference)
* :doc:`Architecture </reference/architecture>` (admin classes, their services
  and tag attributes, the CRUD controller, field descriptions, templates, the
  pool)
* :doc:`Child Admins </reference/child_admin>` (declaring child admins, links
  in the tab menu, routes, models in two admins)
* :doc:`Dashboard </reference/dashboard>` (groups, blocks and their layout,
  statistics and preview blocks, blocks of your own, dashboard actions)
* :doc:`Search </reference/search>` (searchable filters, disabling the search,
  templates, empty result boxes)
* :doc:`The List Action </reference/action_list>` (columns and their options,
  the actions column, editable columns, query, sorting, pagination, filters,
  mosaic view)
* :doc:`The Create and Edit Actions </reference/action_create_edit>` (form
  fields, groups and tabs, custom content, embedded admins, default values)
* :doc:`The Show Action </reference/action_show>` (show fields, groups and
  tabs, custom templates)
* :doc:`The Delete Action </reference/action_delete>` (confirmation,
  preventing deletion, batch deletion)
* :doc:`The Export Action </reference/action_export>` (formats, exported
  fields, custom data sources)
* :doc:`Saving Hooks </reference/saving_hooks>` (hooks of the admin class and
  of the controller)
* :doc:`Form Types </reference/form_types>` (``ModelType``,
  ``ModelListType``, ``ModelAutocompleteType``, ``AdminType``,
  ``CollectionType`` and the other form types, field description options)
* :doc:`Field Types </reference/field_types>` (the field types of the list
  and show pages, their options, types of your own)
* :doc:`Batch Actions </reference/batch_actions>` (defining batch actions,
  running them in a controller, changing the selection)
* :doc:`Console Commands </reference/console>` (generating admins, listing and
  explaining admins, ACL commands)
* :doc:`Troubleshooting </reference/troubleshooting>` (string representation
  of objects, long filter URLs, missing routes)
* :doc:`Breadcrumbs </reference/breadcrumbs>` (how the breadcrumbs are built,
  links to parent objects)

Advanced Topics
~~~~~~~~~~~~~~~

* :doc:`Routing </reference/routing>` (route names and URLs, generating URLs,
  adding and removing routes, persistent parameters)
* :doc:`Translation </reference/translation>` (translation domains, field
  labels, label strategies, extracting labels)
* :doc:`Templates </reference/templates>` (global templates, templates of the
  actions, configuring and finding templates)
* :doc:`Security </reference/security>` (users and login, security handlers,
  roles, access control lists)
* :doc:`Extensions </reference/extensions>` (creating extensions, choosing
  the admins, reordering fields)
* :doc:`Events </reference/events>` (configuration, persistence, query, batch
  action, menu and block events)
* :doc:`Advanced Configuration </reference/advanced_configuration>` (admin
  services, route builders, subclasses, tab menu, action buttons, access to
  custom actions, security handlers, the default controller)
* :doc:`Preview Mode </reference/preview_mode>` (previewing changes before
  saving them)

Cookbook
~~~~~~~~

* :doc:`Select2 </cookbook/recipe_select2>` (disabling it, clearing, tags,
  search thresholds)
* :doc:`iCheck </cookbook/recipe_icheck>` (disabling it globally or for some
  fields)
* :doc:`jQuery UI </cookbook/recipe_jquery_ui>` (adding plugins)
* :doc:`KnpMenu </cookbook/recipe_knp_menu>` (custom menu items, menu
  providers, hiding items)
* :doc:`File Uploads </cookbook/recipe_file_uploads>` (uploading and saving
  files with the Doctrine ORM)
* :doc:`Image Previews </cookbook/recipe_image_previews>` (showing an image
  in the form)
* :doc:`Row Templates </cookbook/recipe_row_templates>` (custom templates for
  list rows)
* :doc:`Sortable Lists </cookbook/recipe_sortable_listing>` (changing the
  position of objects in the list)
* :doc:`Dynamic Form Modification </cookbook/recipe_dynamic_form_modification>`
  (fields that depend on the edited object)
* :doc:`Custom Actions </cookbook/recipe_custom_action>` (actions with and
  without an object)
* :doc:`Decoupling from the CRUD Controller </cookbook/recipe_decouple_crud_controller>`
  (actions in your own controllers)
* :doc:`Mosaic Lists </cookbook/recipe_customizing_a_mosaic_list>`
  (customizing the mosaic view)
* :doc:`Overwriting the Admin Configuration </cookbook/recipe_overwrite_admin_configuration>`
  (changing admins defined by other bundles)
* :doc:`Large Datasets </cookbook/recipe_improve_performance_large_datasets>`
  (the simple pager)
* :doc:`Virtual Fields </cookbook/recipe_virtual_field>` (fields without a
  model property)
* :doc:`Bootlint </cookbook/recipe_bootlint>` (checking the HTML of the admin)
* :doc:`Lock Protection </cookbook/recipe_lock_protection>` (optimistic
  locking of edited objects)
* :doc:`Deleting a Group of Fields </cookbook/recipe_delete_field_group>`
  (removing form groups in extended admins)
* :doc:`Data Mappers </cookbook/recipe_data_mapper>` (domain objects without
  setters)
* :doc:`Persisting Filters </cookbook/recipe_persisting_filters>` (keeping
  the filters of a list in the session)
* :doc:`Users and Login </cookbook/recipe_admin_login>`
  (users, login form and roles with Symfony Security)

Technical Requirements
----------------------

VivaceAdminBundle requires the following:

* PHP 8.2 or higher;
* Symfony 7.4, or Symfony 8.1 or higher;
* a storage bundle; ``vivace-project/admin-orm-bundle`` for Doctrine ORM
  entities.

Vivace has no storage bundle for the Doctrine MongoDB ODM; the
SonataDoctrineMongoDBAdminBundle does not work with Vivace.

Installation
------------

Run the following command to install the bundle and the Doctrine ORM
integration in your application:

.. code-block:: terminal

    $ composer require vivace-project/admin-bundle vivace-project/admin-orm-bundle

The admin comes with its own layout, built on AdminLTE 2 and Bootstrap 3. For
a layout on AdminLTE 4 and Bootstrap 5, with a light and a dark color mode and
without jQuery, install the optional `AdminLTE theme`_ as well (it requires PHP
8.4):

.. code-block:: terminal

    $ composer require vivace-project/adminlte-theme-bundle

Registering the Bundles
~~~~~~~~~~~~~~~~~~~~~~~

The admin relies on several bundles. If you use `Symfony Flex`_, it registers
most of them in ``config/bundles.php`` for you, but not the bundles of
``vivace-project/form-extensions``, ``vivace-project/twig-extensions`` and
``vivace-project/exporter``, because their classes are not at the top level
of their packages. Check ``config/bundles.php`` after the installation and add
the bundles that are missing::

    // config/bundles.php
    return [
        Symfony\Bundle\FrameworkBundle\FrameworkBundle::class => ['all' => true],
        Doctrine\Bundle\DoctrineBundle\DoctrineBundle::class => ['all' => true],
        Symfony\Bundle\SecurityBundle\SecurityBundle::class => ['all' => true],
        Symfony\UX\StimulusBundle\StimulusBundle::class => ['all' => true],
        Symfony\Bundle\TwigBundle\TwigBundle::class => ['all' => true],
        Knp\Bundle\MenuBundle\KnpMenuBundle::class => ['all' => true],
        Vivace\Twig\Bridge\Symfony\VivaceTwigBundle::class => ['all' => true],
        Vivace\Form\Bridge\Symfony\VivaceFormBundle::class => ['all' => true],
        Vivace\BlockBundle\VivaceBlockBundle::class => ['all' => true],
        // optional: enables the export of lists
        Vivace\Exporter\Bridge\Symfony\VivaceExporterBundle::class => ['all' => true],
        Vivace\AdminBundle\VivaceAdminBundle::class => ['all' => true],
        Vivace\AdminORMBundle\VivaceAdminORMBundle::class => ['all' => true],
        // optional: the AdminLTE 4 theme
        Vivace\AdminlteThemeBundle\VivaceAdminlteThemeBundle::class => ['all' => true],
        // ...
    ];

Applications that do not use Symfony Flex also have to install the public
assets of the bundles (Flex runs this command after every ``composer install``
and ``composer update``):

.. code-block:: terminal

    $ php bin/console assets:install

Now follow the :doc:`installation guide </getting_started/installation>` to
configure the admin, load its routes and protect it, and then
:doc:`create your first admin </getting_started/creating_an_admin>`.

Credits
-------

This documentation is based on the documentation of the Sonata Project's
``sonata-project/admin-bundle``, released under the MIT License.

.. _`AdminLTE theme`: https://github.com/vivace-project/adminlte-theme-bundle
.. _`Symfony Flex`: https://symfony.com/doc/current/setup/flex.html
