The Create and Edit Actions
===========================

This chapter covers the create and edit actions: the fields and groups of
their form, its options and the settings that affect both pages. Both actions
use the same form, built in ``configureFormFields()``, and the same template.

Basic Configuration
-------------------

These options of the configuration affect the create and edit pages:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            html5_validate: true     # lets the browser validate the form before submitting it
            confirm_exit: true       # asks before leaving a page with a changed form
            js_debug: false          # logs debug messages of the admin's JavaScript
            use_select2: true        # enhances select fields with Select2
            use_icheck: true         # enhances checkboxes and radio buttons with iCheck
            use_bootlint: false      # checks the HTML of each page with Bootlint
            use_stickyforms: true    # keeps the form buttons visible while scrolling
            form_type: standard      # or "horizontal": labels next to the fields

        templates:
            edit: '@VivaceAdmin/CRUD/edit.html.twig'
            tab_menu_template: '@VivaceAdmin/Core/tab_menu_template.html.twig'

`Select2`_, `iCheck`_ and `Bootlint`_ are JavaScript libraries of the default
layout. The `AdminLTE theme`_ replaces Select2 with Tom Select (``use_select2``
still decides whether select fields are enhanced) and ignores ``use_icheck``
and ``use_bootlint``.

Routes
------

You can disable creating or editing objects by removing the corresponding
routes in your admin class. See :doc:`Routing </reference/routing>` for more
about routes::

    // src/Admin/PersonAdmin.php
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class PersonAdmin extends AbstractAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            // no edit page: objects can't be changed once they exist
            $collection->remove('edit');

            // no create page: the "Add new" buttons disappear as well
            $collection->remove('create');
        }
    }

Adding Form Fields
------------------

In ``configureFormFields()``, you define the fields of the form. You can put
the fields into groups, and the groups into tabs::

    // src/Admin/PersonAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\NumberType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Form\FormMapper;

    final class PersonAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->tab('General') // the tab is optional
                    ->with('Address') // so is the group
                        ->add('title') // the type is guessed
                        ->add('streetName', TextType::class)
                        ->add('houseNumber', NumberType::class)
                        ->add('houseNumberAddition', TextType::class, ['required' => false])
                    ->end() // ends the group
                ->end() // ends the tab
            ;
        }
    }

Fields you add outside of a group go into a group named after the label of
the admin, and groups outside of a tab into a tab named "default", which the
page doesn't show as a tab. If you add fields before the first ``with()``,
close their group with ``end()`` before you open the next one.

The ``add()`` method has four arguments:

``name``
    The name of the property of the model. The model must give access to it,
    through a getter and a setter or a public property.
``type``
    The form type of the field. With ``null`` (the default), the Form component
    guesses it. See :doc:`Form Types </reference/form_types>` for the form
    types of the admin.
``options``
    The options of the form type.
``fieldDescriptionOptions``
    The options of the field description, which the admin and the templates
    use, for example ``role`` to show the field only to some users. See
    :ref:`the field description options <form_types_fielddescription_options>`.

Form Group Options
------------------

The second argument of ``with()`` holds the options of the group:

``class``
    The CSS classes of the group, for example a column width like
    ``col-md-6``. Default: ``col-md-12``.
``box_class``
    The CSS classes of the box around the fields. Default: ``box box-primary``.
``label``
    The title of the group. Default: the name of the group, turned into a
    label by the label translator strategy of the admin.
``description``
    A text shown above the fields of the group. The admin translates it and
    renders it as HTML.
``translation_domain``
    The translation domain of the title and the description. Default: the
    translation domain of the admin. ``false`` shows both untranslated.
``empty_message``
    The text shown when the group has no fields, for example because the user
    lacks the ``role`` of all of them. Default: ``message_form_group_empty``
    ("No fields available."). ``false`` shows nothing.

The ``tab()`` method takes the ``label``, ``description`` and
``translation_domain`` options as well. To set options::

    // src/Admin/PersonAdmin.php

    // ...
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->tab('General')
                ->with('Address', [
                    'class' => 'col-md-8',
                    'box_class' => 'box box-solid box-danger',
                    'description' => 'The address where the person lives.',
                ])
                    ->add('title')
                    // ...
                ->end()
            ->end()
        ;
    }

``col-md-8`` is a class of the Bootstrap grid, ``box box-solid box-danger``
classes of AdminLTE 2. The AdminLTE theme translates the ``box`` classes into
the cards of AdminLTE 4.

Removing Fields and Groups
--------------------------

When you extend an admin class, you can remove fields, groups and tabs the
parent class added. For a group outside of any tab, leave out the second
argument of ``removeGroup()``::

    // src/Admin/EmployeeAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;

    final class EmployeeAdmin extends PersonAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            parent::configureFormFields($form);

            // remove one field
            $form->remove('houseNumberAddition');

            // remove a group of a tab, and the tab if it is empty then
            $form->removeGroup('Address', 'General', true);

            // remove a whole tab with its groups
            // $form->removeTab('General');
        }
    }

The parent admin class must not be ``final`` for this.

Displaying Custom Content
-------------------------

To show something between the fields that is not a field of the model, for
example a map, add a ``Vivace\AdminBundle\Form\Type\TemplateType`` field. It
renders a template of your choice and is not mapped to the model::

    // src/Admin/PersonAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Form\Type\TemplateType;

    // ...
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('title')
            ->add('map', TemplateType::class, [
                'template' => 'admin/person/map.html.twig',
                'parameters' => [
                    'zoom' => 15,
                ],
            ])
            ->add('streetName', TextType::class)
        ;
    }

The template receives the ``parameters`` and the variables ``object`` (the
edited object), ``admin`` and ``field_description``:

.. code-block:: html+twig

    {# templates/admin/person/map.html.twig #}
    <a href="https://www.openstreetmap.org/search?query={{ object.streetName|url_encode }}#map={{ zoom }}">
        {{ object.title }}
    </a>

Embedding Other Admins
----------------------

A form can contain the forms or lists of other admins, for the associations of
the model:

* ``Vivace\AdminBundle\Form\Type\AdminType`` embeds the form of the admin of a
  one-to-one or many-to-one association;
* ``Vivace\Form\Type\CollectionType`` embeds the forms of the admin of a
  one-to-many association, as rows or as a table;
* ``ModelType``, ``ModelListType`` and ``ModelAutocompleteType`` select
  objects of the association and can open the admin of the associated model
  in a dialog.

The :doc:`Form Types </reference/form_types>` chapter describes them and
their options. The associated model needs an admin class of its own; to keep
it out of the menu, give its service tag ``show_in_dashboard: false``.

Default Values of New Objects
-----------------------------

The create page starts with a new instance of the model. To give it default
values, override ``alterNewInstance()``::

    // src/Admin/OrderAdmin.php

    // ...
    protected function alterNewInstance(object $object): void
    {
        $object->setOrderDate(new \DateTimeImmutable());
    }

Form Options
------------

``configureFormOptions()`` sets the options of the form itself, for example
its validation groups::

    // src/Admin/PersonAdmin.php

    // ...
    protected function configureFormOptions(array &$formOptions): void
    {
        $formOptions['validation_groups'] = ['Default', 'admin'];
    }

After Saving
------------

The create page has three buttons: "Create" saves the object and opens its
edit page, "Create and return to list" goes back to the list, and "Create and
add another" opens an empty create page. The edit page has "Update" and
"Update and close". After saving, the admin shows the edit page of the object,
or its show page if the user may not edit it, or the list.

To run code before or after the object is saved, see
:doc:`Saving Hooks </reference/saving_hooks>`.

.. _`Select2`: https://select2.org/
.. _`iCheck`: https://github.com/fronteed/icheck
.. _`Bootlint`: https://github.com/twbs/bootlint
.. _`AdminLTE theme`: https://github.com/vivace-project/adminlte-theme-bundle
