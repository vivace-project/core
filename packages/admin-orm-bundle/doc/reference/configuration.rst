Configuration
=============

The options of VivaceAdminORMBundle live under the ``vivace_admin_orm`` key.
All of them are optional, and most applications need none. The configuration
of the admin itself (``vivace_admin``) is described in the documentation of
`VivaceAdminBundle`_.

Full Configuration
------------------

.. code-block:: yaml

    # config/packages/vivace_admin_orm.yaml
    vivace_admin_orm:
        # the entity manager of the service "vivace.admin.entity_manager";
        # null means Doctrine's default entity manager
        entity_manager: ~

        # used only when EntityAudit is installed
        audit:
            force: true

        # the templates that render a value of a field type
        templates:
            types:
                list:
                    # field type: template
                    date: 'admin/field/list_date.html.twig'
                show:
                    date: 'admin/field/show_date.html.twig'

Entity Manager
--------------

``entity_manager`` (default: ``null``) is the name of the entity manager that
the service ``vivace.admin.entity_manager`` returns. ``null`` stands for
Doctrine's default entity manager.

The admins don't use this option: an admin always works with the entity
manager that Doctrine maps its entity class to. An application with several
entity managers therefore needs no configuration for the admin.

Audit
-----

``audit.force`` (default: ``true``) decides which entities EntityAudit audits
for the admin. It only has an effect when the EntityAudit bundle is installed,
see :doc:`Audit with EntityAudit </reference/audit>`.

Templates of the Field Types
----------------------------

Every field of a list or a show page has a type, which you pass to
``ListMapper::add()`` or ``ShowMapper::add()`` or which the bundle guesses from
the Doctrine mapping. The type selects the template that renders the value.
``templates.types.list`` and ``templates.types.show`` map field types to
templates.

Your entries replace the default template of these types and keep the defaults
of all other types. For example, to show dates in a format of your own:

.. code-block:: yaml

    # config/packages/vivace_admin_orm.yaml
    vivace_admin_orm:
        templates:
            types:
                list:
                    date: 'admin/field/list_date.html.twig'
                show:
                    date: 'admin/field/show_date.html.twig'

.. code-block:: html+twig

    {# templates/admin/field/list_date.html.twig #}
    {% extends '@VivaceAdmin/CRUD/list_date.html.twig' %}

    {% block field %}
        {%- if value is not empty -%}
            <time datetime="{{ value|date('Y-m-d') }}">{{ value|date('d.m.Y') }}</time>
        {%- endif -%}
    {% endblock %}

The defaults come from VivaceAdminBundle (the constants ``LIST_TEMPLATES`` and
``SHOW_TEMPLATES`` of ``Vivace\AdminBundle\Templating\TemplateRegistryInterface``):

.. code-block:: yaml

    # config/packages/vivace_admin_orm.yaml
    vivace_admin_orm:
        templates:
            types:
                list:
                    array:        '@VivaceAdmin/CRUD/list_array.html.twig'
                    boolean:      '@VivaceAdmin/CRUD/list_boolean.html.twig'
                    date:         '@VivaceAdmin/CRUD/list_date.html.twig'
                    time:         '@VivaceAdmin/CRUD/list_time.html.twig'
                    datetime:     '@VivaceAdmin/CRUD/list_datetime.html.twig'
                    textarea:     '@VivaceAdmin/CRUD/list_string.html.twig'
                    email:        '@VivaceAdmin/CRUD/list_email.html.twig'
                    enum:         '@VivaceAdmin/CRUD/list_enum.html.twig'
                    trans:        '@VivaceAdmin/CRUD/list_trans.html.twig'
                    string:       '@VivaceAdmin/CRUD/list_string.html.twig'
                    integer:      '@VivaceAdmin/CRUD/list_string.html.twig'
                    float:        '@VivaceAdmin/CRUD/list_string.html.twig'
                    identifier:   '@VivaceAdmin/CRUD/list_string.html.twig'
                    currency:     '@VivaceAdmin/CRUD/list_currency.html.twig'
                    percent:      '@VivaceAdmin/CRUD/list_percent.html.twig'
                    choice:       '@VivaceAdmin/CRUD/list_choice.html.twig'
                    url:          '@VivaceAdmin/CRUD/list_url.html.twig'
                    html:         '@VivaceAdmin/CRUD/list_html.html.twig'
                    many_to_many: '@VivaceAdmin/CRUD/Association/list_many_to_many.html.twig'
                    many_to_one:  '@VivaceAdmin/CRUD/Association/list_many_to_one.html.twig'
                    one_to_many:  '@VivaceAdmin/CRUD/Association/list_one_to_many.html.twig'
                    one_to_one:   '@VivaceAdmin/CRUD/Association/list_one_to_one.html.twig'
                show:
                    array:        '@VivaceAdmin/CRUD/show_array.html.twig'
                    boolean:      '@VivaceAdmin/CRUD/show_boolean.html.twig'
                    date:         '@VivaceAdmin/CRUD/show_date.html.twig'
                    time:         '@VivaceAdmin/CRUD/show_time.html.twig'
                    datetime:     '@VivaceAdmin/CRUD/show_datetime.html.twig'
                    email:        '@VivaceAdmin/CRUD/show_email.html.twig'
                    enum:         '@VivaceAdmin/CRUD/show_enum.html.twig'
                    trans:        '@VivaceAdmin/CRUD/show_trans.html.twig'
                    string:       '@VivaceAdmin/CRUD/base_show_field.html.twig'
                    integer:      '@VivaceAdmin/CRUD/base_show_field.html.twig'
                    float:        '@VivaceAdmin/CRUD/base_show_field.html.twig'
                    currency:     '@VivaceAdmin/CRUD/show_currency.html.twig'
                    percent:      '@VivaceAdmin/CRUD/show_percent.html.twig'
                    choice:       '@VivaceAdmin/CRUD/show_choice.html.twig'
                    url:          '@VivaceAdmin/CRUD/show_url.html.twig'
                    html:         '@VivaceAdmin/CRUD/show_html.html.twig'
                    many_to_many: '@VivaceAdmin/CRUD/Association/show_many_to_many.html.twig'
                    many_to_one:  '@VivaceAdmin/CRUD/Association/show_many_to_one.html.twig'
                    one_to_many:  '@VivaceAdmin/CRUD/Association/show_one_to_many.html.twig'
                    one_to_one:   '@VivaceAdmin/CRUD/Association/show_one_to_one.html.twig'

The bundle guesses the field type from the Doctrine mapping of the property
when you pass no type:

* ``array``: the Doctrine types ``array``, ``simple_array``, ``json`` and
  ``json_array``;
* ``boolean``: ``boolean``;
* ``date``: ``date`` and ``date_immutable``;
* ``datetime``: ``datetime``, ``datetime_immutable``, ``datetimetz``,
  ``datetimetz_immutable`` and ``vardatetime``;
* ``time``: ``time`` and ``time_immutable``;
* ``float``: ``decimal`` and ``float``;
* ``integer``: ``integer``, ``bigint`` and ``smallint``;
* ``string``: ``string`` and every type not listed here;
* ``textarea``: ``text``;
* ``enum``: a column mapped to a PHP enum (``enumType``);
* ``one_to_one``, ``many_to_one``, ``one_to_many`` and ``many_to_many``: the
  associations of these kinds.

The constants of ``Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface``
(``TYPE_DATE``, ``TYPE_CURRENCY``, ...) name the field types in PHP code.

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
