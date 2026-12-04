Templates
=========

Three kinds of templates render an admin: the templates of its pages, the
templates of the field types, and the form themes.

Templates of the Pages
----------------------

The layout and the pages of the admin (list, show, edit, ...) are options of
VivaceAdminBundle:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            # the global templates
            layout: '@VivaceAdmin/standard_layout.html.twig'
            ajax: '@VivaceAdmin/ajax_layout.html.twig'

            # the templates of the actions, which extend the global templates
            list: '@VivaceAdmin/CRUD/list.html.twig'
            show: '@VivaceAdmin/CRUD/show.html.twig'
            edit: '@VivaceAdmin/CRUD/edit.html.twig'

The values above are the defaults. The documentation of `VivaceAdminBundle`_
lists all templates and how to change them for a single admin.

Templates of the Field Types
----------------------------

A value in a list or on a show page is rendered by the template of its field
type (``date``, ``currency``, ``many_to_one``, ...). VivaceAdminORMBundle
holds the templates of the field types for the Doctrine admins under
``vivace_admin_orm.templates.types``:

.. code-block:: yaml

    # config/packages/vivace_admin_orm.yaml
    vivace_admin_orm:
        templates:
            types:
                list:
                    date: 'admin/field/list_date.html.twig'
                    currency: 'admin/field/list_currency.html.twig'
                show:
                    date: 'admin/field/show_date.html.twig'
                    currency: 'admin/field/show_currency.html.twig'

Your entries replace the default templates of these types; all other types keep
theirs. :doc:`Configuration </reference/configuration>` lists the defaults and
how the bundle guesses the type of a field. A template of a field type
extends the default template and overrides its block ``field``:

.. code-block:: html+twig

    {# templates/admin/field/show_currency.html.twig #}
    {% extends '@VivaceAdmin/CRUD/show_currency.html.twig' %}

    {% block field %}
        {%- if value is not null -%}
            {{ field_description.option('currency') }} {{ value|number_format(2, '.', "'") }}
        {%- endif -%}
    {% endblock %}

To use a different template for a single field, pass the option ``template``
to ``ListMapper::add()`` or ``ShowMapper::add()``.

Form Themes
-----------

For the forms and filters of the Doctrine admins, the bundle adds two form
themes: ``@VivaceAdminORM/Form/form_admin_fields.html.twig`` for the forms and
``@VivaceAdminORM/Form/filter_admin_fields.html.twig`` for the filters. They
extend the themes of VivaceAdminBundle and render the widgets of the
associations. The bundle puts them in front of the form themes you configure
(``vivace_admin.templates.form_theme`` and ``filter_theme``, or the calls
``setFormTheme()`` and ``setFilterTheme()`` of an admin service), so that your
themes take precedence.

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
