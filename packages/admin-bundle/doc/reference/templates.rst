Templates
=========

VivaceAdminBundle renders its pages with many Twig templates, organized in
``Resources/views/`` of the bundle: the layouts at the top, the pages of the
CRUD actions in ``CRUD/``, the dashboard and search in ``Core/``, the buttons
in ``Button/`` and so on. They use Twig inheritance a lot: even a simple page
is rendered from several templates. This page explains which templates exist
and how to replace them; :doc:`architecture` explains how they work together.

The storage bundle adds templates of its own, for example for the fields of
associations, which are not covered here.

Global Templates
----------------

Every page extends one of two layouts:

* ``layout``: ``@VivaceAdmin/standard_layout.html.twig``, for normal requests;
* ``ajax``: ``@VivaceAdmin/ajax_layout.html.twig``, for AJAX requests, for
  example the forms in modal dialogs.

The standard layout contains everything that is on every page: the logo and
title, the top bar, the menu, the breadcrumb, the flash messages, the
stylesheets and the scripts. The AJAX layout contains none of these.

The templates of the actions do not name a layout. They extend the
``base_template`` variable, which the controller sets to one of the two
layouts. A change to the layout therefore applies to every page.

A typical change is your own layout that extends the standard one and
overrides some of its blocks, for example to add a link to the top bar:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            layout: admin/layout.html.twig

.. code-block:: html+twig

    {# templates/admin/layout.html.twig #}
    {% extends '@VivaceAdmin/standard_layout.html.twig' %}

    {% block vivace_top_nav_menu_add_block %}
        <li><a href="{{ path('app_help') }}"><i class="fas fa-circle-question" aria-hidden="true"></i></a></li>
        {{ parent() }}
    {% endblock %}

The layout has blocks for every part of the page, among them
``vivace_header``, ``vivace_nav``, ``vivace_breadcrumb``,
``vivace_top_nav_menu``, ``vivace_top_nav_menu_add_block``,
``vivace_top_nav_menu_user_block``, ``vivace_left_side``,
``side_bar_before_nav``, ``side_bar_nav``, ``side_bar_after_nav``,
``side_bar_after_nav_content``, ``vivace_page_content``,
``vivace_admin_content``, ``notice``, ``meta_tags``, ``stylesheets`` and
``javascripts``.

Templates of the Actions
------------------------

Each action of the CRUD controller, the dashboard and the search render their
own template. The first column is the key of the template in the
configuration:

======================= ==================================================== ==========================================
Key                     Default                                              Used by
======================= ==================================================== ==========================================
``list``                ``@VivaceAdmin/CRUD/list.html.twig``                 the list
``show``                ``@VivaceAdmin/CRUD/show.html.twig``                 the show page, a revision of the history
``edit``                ``@VivaceAdmin/CRUD/edit.html.twig``                 the create and the edit page
``preview``             ``@VivaceAdmin/CRUD/preview.html.twig``              the :doc:`preview mode <preview_mode>`
``delete``              ``@VivaceAdmin/CRUD/delete.html.twig``               the confirmation of a delete
``batch_confirmation``  ``@VivaceAdmin/CRUD/batch_confirmation.html.twig``   the confirmation of a batch action
``history``             ``@VivaceAdmin/CRUD/history.html.twig``              the history of an object
``show_compare``        ``@VivaceAdmin/CRUD/show_compare.html.twig``         the comparison of two revisions
``acl``                 ``@VivaceAdmin/CRUD/acl.html.twig``                  the ACL editor
``dashboard``           ``@VivaceAdmin/Core/dashboard.html.twig``            the dashboard
``search``              ``@VivaceAdmin/Core/search.html.twig``               the global search
======================= ==================================================== ==========================================

Most of them only extend a ``base_*`` template (``list.html.twig`` extends
``base_list.html.twig``) and exist so you can replace them with a template of
your own that extends the base template and changes some of its blocks,
instead of copying the whole page.

Other Templates
---------------

These templates render parts of the pages:

``user_block``
    The entries of the user menu in the top bar, as ``<li>`` elements. It is
    empty by default, so the user menu is not shown. The layout includes it
    only for a logged-in user; see :doc:`/cookbook/recipe_admin_login` for an
    example with a logout link.

``add_block``
    The menu in the top bar that creates new objects of all admins.

``list_block``
    The block of the dashboard that lists the admins with their actions (see
    :doc:`dashboard`).

``search_result_block``
    The block of one admin on the page of the global search.

``inner_list_row``, ``base_list_field``
    A row of the list and a cell of the list; see
    :doc:`/cookbook/recipe_row_templates`.

``outer_list_rows_list``, ``outer_list_rows_mosaic``
    The rows of the list and of the mosaic view; see
    :doc:`/cookbook/recipe_customizing_a_mosaic_list`.

``batch``, ``select``
    The checkbox of a row for batch actions, and the button that selects a row
    when a list is opened in a modal dialog to choose a related object.

``pager_links``, ``pager_results``
    The page links below the list and the selection of the number of rows per
    page. With the simple pager, ``pager_results`` is
    ``@VivaceAdmin/Pager/simple_pager_results.html.twig`` unless you set it
    (see :doc:`/cookbook/recipe_improve_performance_large_datasets`).

``action``
    A generic page for your own actions; see
    :doc:`/cookbook/recipe_custom_action`.

``action_create``
    The create action on the dashboard, with one entry per subclass for admins
    with subclasses.

``button_create``, ``button_edit``, ``button_show``, ``button_list``, ``button_history``, ``button_acl``
    The buttons at the top of the pages of an admin.

``short_object_description``
    The short description of an object that fields of related objects show.

``history_revision_timestamp``
    The date of a revision in the history of an object.

``tab_menu_template``, ``knp_menu_template``
    The templates of the tab menu of the admin pages and of the menu in the
    sidebar (see :doc:`/cookbook/recipe_knp_menu`).

``filter``
    The form theme of the filters.

Configuring Templates
---------------------

There are three ways to replace a template.

For All Admins
~~~~~~~~~~~~~~

Set the template in the configuration. These are the templates and their
defaults:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            layout:                     '@VivaceAdmin/standard_layout.html.twig'
            ajax:                       '@VivaceAdmin/ajax_layout.html.twig'
            dashboard:                  '@VivaceAdmin/Core/dashboard.html.twig'
            search:                     '@VivaceAdmin/Core/search.html.twig'
            list:                       '@VivaceAdmin/CRUD/list.html.twig'
            filter:                     '@VivaceAdmin/Form/filter_admin_fields.html.twig'
            show:                       '@VivaceAdmin/CRUD/show.html.twig'
            show_compare:               '@VivaceAdmin/CRUD/show_compare.html.twig'
            edit:                       '@VivaceAdmin/CRUD/edit.html.twig'
            preview:                    '@VivaceAdmin/CRUD/preview.html.twig'
            history:                    '@VivaceAdmin/CRUD/history.html.twig'
            acl:                        '@VivaceAdmin/CRUD/acl.html.twig'
            history_revision_timestamp: '@VivaceAdmin/CRUD/history_revision_timestamp.html.twig'
            action:                     '@VivaceAdmin/CRUD/action.html.twig'
            select:                     '@VivaceAdmin/CRUD/list__select.html.twig'
            list_block:                 '@VivaceAdmin/Block/block_admin_list.html.twig'
            search_result_block:        '@VivaceAdmin/Block/block_search_result.html.twig'
            short_object_description:   '@VivaceAdmin/Helper/short-object-description.html.twig'
            delete:                     '@VivaceAdmin/CRUD/delete.html.twig'
            batch:                      '@VivaceAdmin/CRUD/list__batch.html.twig'
            batch_confirmation:         '@VivaceAdmin/CRUD/batch_confirmation.html.twig'
            inner_list_row:             '@VivaceAdmin/CRUD/list_inner_row.html.twig'
            outer_list_rows_mosaic:     '@VivaceAdmin/CRUD/list_outer_rows_mosaic.html.twig'
            outer_list_rows_list:       '@VivaceAdmin/CRUD/list_outer_rows_list.html.twig'
            base_list_field:            '@VivaceAdmin/CRUD/base_list_field.html.twig'
            pager_links:                '@VivaceAdmin/Pager/links.html.twig'
            pager_results:              '@VivaceAdmin/Pager/results.html.twig'
            tab_menu_template:          '@VivaceAdmin/Core/tab_menu_template.html.twig'
            knp_menu_template:          '@VivaceAdmin/Menu/vivace_menu.html.twig'
            action_create:              '@VivaceAdmin/CRUD/dashboard__action_create.html.twig'
            user_block:                 '@VivaceAdmin/Core/user_block.html.twig'
            add_block:                  '@VivaceAdmin/Core/add_block.html.twig'
            button_acl:                 '@VivaceAdmin/Button/acl_button.html.twig'
            button_create:              '@VivaceAdmin/Button/create_button.html.twig'
            button_edit:                '@VivaceAdmin/Button/edit_button.html.twig'
            button_history:             '@VivaceAdmin/Button/history_button.html.twig'
            button_list:                '@VivaceAdmin/Button/list_button.html.twig'
            button_show:                '@VivaceAdmin/Button/show_button.html.twig'
            # additional form themes for the forms and the filters of all admins
            form_theme:                 []
            filter_theme:               []

This applies to every admin, also to the admins of other bundles.

For One Admin
~~~~~~~~~~~~~

Each admin has its own template registry, which starts with the templates of
the configuration. Change a template of one admin in its ``configure()``
method::

    // src/Admin/ProductAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;

    final class ProductAdmin extends AbstractAdmin
    {
        protected function configure(): void
        {
            $this->setTemplate('edit', 'admin/product/edit.html.twig');
        }
    }

or with a method call in its service definition, ``setTemplates()`` (in the
plural) sets several at once:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.product:
            class: App\Admin\ProductAdmin
            calls:
                - [setTemplate, ['edit', 'admin/product/edit.html.twig']]
                - [setTemplates, [{ list: 'admin/product/list.html.twig', show: 'admin/product/show.html.twig' }]]
            tags:
                - { name: vivace.admin, model_class: App\Entity\Product, manager_type: orm, label: Products }

The templates of an admin take precedence over those of the configuration, so
you can set a template for all admins and another one for a single admin.

By Overriding the Bundle Template
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

Like any Symfony bundle template, a template of the admin can be replaced by a
file of the same path in ``templates/bundles/VivaceAdminBundle/``. For
example, ``templates/bundles/VivaceAdminBundle/CRUD/base_show_field.html.twig``
replaces the template of all fields of all show pages, also of templates that
are not in the configuration. To change only some blocks, extend the original
with the ``!`` prefix:

.. code-block:: html+twig

    {# templates/bundles/VivaceAdminBundle/CRUD/base_show_field.html.twig #}
    {% extends '@!VivaceAdmin/CRUD/base_show_field.html.twig' %}

    {% block name %}
        <strong>{{ parent() }}</strong>
    {% endblock %}

Prefer the configuration where it is possible: an overridden bundle template
applies everywhere and must follow its original when the bundle changes it.

Finding the Configured Templates
--------------------------------

In Twig, ``get_admin_template()`` returns a template of an admin, and
``get_global_template()`` one of the configuration:

.. code-block:: html+twig

    {# templates/admin/post/list_title.html.twig #}
    {% extends get_admin_template('base_list_field', admin.code) %}

    {% block field %}
        {# ... #}
    {% endblock %}

In PHP, an admin returns its registry with ``getTemplateRegistry()``, whose
``getTemplate($name)`` returns a template. Outside the admin, the registry of
an admin is the service ``<admin service id>.template_registry``, for example
``admin.product.template_registry``; the registry of the configuration is
``vivace.admin.global_template_registry``.

.. note::

    The optional ``vivace-project/adminlte-theme-bundle`` replaces the
    templates of the admin with its own, on Bootstrap 5. Templates of your
    project in ``templates/bundles/VivaceAdminBundle/`` still take precedence
    over the theme's and need Bootstrap 5 markup then; to change some blocks
    of the theme's version, extend
    ``@VivaceAdminlteTheme/vivace/VivaceAdmin/...`` instead of
    ``@!VivaceAdmin/...``. Templates set in the configuration or in an admin
    are used as they are.
