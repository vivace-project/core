The Show Action
===============

This chapter covers the show action, the page that displays the details of
one object, and its options.

Routes
------

You can disable the show page by removing its route in your admin class. See
:doc:`Routing </reference/routing>` for more about routes::

    // src/Admin/PersonAdmin.php
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class PersonAdmin extends AbstractAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            $collection->remove('show');
        }
    }

Without a show page, identifier fields in the list link to nothing unless you
change ``default_admin_route`` (see :doc:`Configuration </reference/configuration>`)
or the ``route`` option of the field.

Adding Fields
-------------

In ``configureShowFields()``, you define the fields of the show page. The
``add()`` method of the ``ShowMapper`` takes the name of the field, its type
and the options of its field description. Without a type, the storage bundle
guesses it from the mapping of the property::

    // src/Admin/ClientAdmin.php
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
    use Vivace\AdminBundle\Show\ShowMapper;

    final class ClientAdmin extends AbstractAdmin
    {
        protected function configureShowFields(ShowMapper $show): void
        {
            $show
                // the type is guessed
                ->add('name')
                ->add('phone')
                ->add('email')

                // "yes" on a green or "no" on a red label
                ->add('newsletter', FieldDescriptionInterface::TYPE_BOOLEAN)

                // the related object, linked to its show page; it needs a
                // __toString() method or the "associated_property" option
                ->add('accountManager')

                // a property of a related object
                ->add('accountManager.email', null, [
                    'label' => 'Account manager email',
                ])
            ;
        }
    }

The :doc:`Field Types </reference/field_types>` chapter lists the types and
their options. The ``label`` option sets the label of a field; ``false``
leaves it empty.

The field name doesn't have to be a mapped property: a getter of the model
works as well, for example ``fullName`` for ``getFullName()``. Fields without
a mapping are shown as strings unless you give them a type.

Groups and Tabs
---------------

Like the form, the show page groups fields with ``with()`` and puts groups into
tabs with ``tab()``. The second argument of ``with()`` holds the options of the
group:

``class``
    The CSS classes of the group, for example a column width like
    ``col-md-6``. Default: ``col-md-12``.
``box_class``
    The CSS classes of the box around the fields. Default: ``box box-primary``.
``label``
    The title of the group. Default: the name of the group, turned into a
    label by the label translator strategy of the admin.
``translation_domain``
    The translation domain of the title. Default: the translation domain of
    the admin. ``false`` shows the title untranslated.

::

    // src/Admin/PersonAdmin.php

    // ...
    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            ->tab('General') // the tab is optional
                ->with('Address', [
                    'class' => 'col-md-8',
                    'box_class' => 'box box-solid box-danger',
                ])
                    ->add('title')
                    // ...
                ->end()
            ->end()
        ;
    }

.. note::

    Unlike the form, the show page displays no ``description`` of a group. The
    ``description`` of a tab is displayed above its groups, without
    translation.

Removing Fields, Groups and Tabs
--------------------------------

When you extend an admin class, you can remove fields, groups and tabs the
parent class added::

    // src/Admin/EmployeeAdmin.php
    use Vivace\AdminBundle\Show\ShowMapper;

    final class EmployeeAdmin extends PersonAdmin
    {
        protected function configureShowFields(ShowMapper $show): void
        {
            parent::configureShowFields($show);

            // remove one field
            $show->remove('title');

            // remove a group of a tab, and the tab if it is empty then
            $show->removeGroup('Address', 'General', true);

            // remove a whole tab with its groups
            // $show->removeTab('General');
        }
    }

For a group outside of any tab, leave out the second argument of
``removeGroup()``. The parent admin class must not be ``final`` for this.

Using a Custom Template
-----------------------

The show page uses the template ``@VivaceAdmin/CRUD/show.html.twig``. To
change the page, write a template that extends
``@VivaceAdmin/CRUD/base_show.html.twig`` and overrides its blocks:

.. code-block:: html+twig

    {# templates/admin/client/show.html.twig #}
    {% extends '@VivaceAdmin/CRUD/base_show.html.twig' %}

    {% block show %}
        <p class="lead">{{ object.name }}, client since {{ object.createdAt|date('Y') }}</p>

        {{ parent() }}
    {% endblock %}

Extending the template instead of copying it keeps your page working when the
original template changes. Its blocks include ``show`` (the whole content),
``show_groups``, ``show_title`` and ``show_field``.

Use the template for all admins in the configuration:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            show: 'admin/client/show.html.twig'

Or for one admin, with a call in its service definition:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.client:
            class: App\Admin\ClientAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Client, manager_type: orm, label: Clients }
            calls:
                - [setTemplate, ['show', 'admin/client/show.html.twig']]

The :doc:`templates chapter </reference/templates>` describes all templates
and how to configure them.
