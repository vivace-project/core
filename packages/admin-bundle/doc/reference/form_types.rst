Form Types
==========

The create and edit forms of an admin are Symfony forms. In
``configureFormFields()`` you can use every `Symfony form type`_ and configure
it as usual. For associations between models, the admin adds form types that
work with the admin of the related model: they select, create, edit or embed
related objects with the forms and lists you already configured there.

========================================================  =============================================================
Form type                                                 Use it to
========================================================  =============================================================
``Vivace\AdminBundle\Form\Type\ModelType``                choose existing objects in a select list
``Vivace\AdminBundle\Form\Type\ModelListType``            choose one object in the list of its admin, in a dialog
``Vivace\AdminBundle\Form\Type\ModelAutocompleteType``    search existing objects while typing
``Vivace\AdminBundle\Form\Type\ModelHiddenType``          keep the identifier of an object in a hidden field
``Vivace\AdminBundle\Form\Type\ModelReferenceType``       enter the identifier of an object in a text field
``Vivace\AdminBundle\Form\Type\AdminType``                embed the form of a related object
``Vivace\Form\Type\CollectionType``                       add, edit and remove the objects of a to-many association
``Vivace\AdminBundle\Form\Type\CollectionType``           add and remove the entries of a Symfony collection
``Vivace\AdminBundle\Form\Type\ChoiceFieldMaskType``      show only the fields that belong to the selected choice
``Vivace\AdminBundle\Form\Type\TemplateType``             render a template of your own between the fields
========================================================  =============================================================

The types for related models need the class of the related model and the
model manager (options ``class`` and ``model_manager``). The admin sets both
from the mapping of the property, so you rarely pass them yourself.

.. _field-types-model:

ModelType
---------

``Vivace\AdminBundle\Form\Type\ModelType`` lets users choose existing objects
of the related model. It extends Symfony's ``ChoiceType`` and renders a select
list by default. Next to it, a button opens the create form of the related
admin in a dialog; after saving, the new object is selected.

For example, a customer has an account manager, a ``User`` managed by the
user admin::

    // src/Admin/CustomerAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelType;

    final class CustomerAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('accountManager', ModelType::class, [
                    'required' => false,
                    'placeholder' => 'Nobody',
                    'btn_add' => false,
                ])
            ;
        }
    }

The type needs an admin for the related model: without one, the field
shows the related object as text. If several admins manage that model, choose
one with the ``admin_code`` option, see
:ref:`FieldDescription options <form_types_fielddescription_options>`.

The options of ``ModelType`` are:

``property``
  Defaults to ``null``. A `property path`_ of the related model whose value is
  the label of each choice. Without it, the related model needs a
  ``__toString()`` method.

``query``
  Defaults to ``null``. A query that selects the available choices, instead of
  all objects of the related model. With ``vivace-project/admin-orm-bundle``
  it may be a Doctrine ``QueryBuilder``, a Doctrine query or a proxy query::

      // src/Admin/ProductAdmin.php
      use App\Entity\Category;
      use Vivace\AdminBundle\Form\FormMapper;
      use Vivace\AdminBundle\Form\Type\ModelType;
      use Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface;

      protected function configureFormFields(FormMapper $form): void
      {
          $query = $this->getModelManager()->createQuery(Category::class, 'c');
          \assert($query instanceof ProxyQueryInterface);
          $query->getQueryBuilder()
              ->andWhere('c.active = true')
              ->orderBy('c.name', 'ASC');

          $form
              ->add('category', ModelType::class, [
                  'property' => 'name',
                  'query' => $query,
              ])
          ;
      }

``multiple``, ``expanded``, ``choices`` and ``preferred_choices``
  The options of Symfony's ``ChoiceType``, with the same defaults: ``multiple``
  and ``expanded`` are ``false``, ``choices`` is ``null`` (all objects or the
  result of ``query``) and ``preferred_choices`` is ``[]``. Use ``multiple`` for
  a to-many association.

``choice_loader``
  Defaults to a ``Vivace\AdminBundle\Form\ChoiceList\ModelChoiceLoader`` built
  from the options above.

``btn_add``, ``btn_list``, ``btn_delete`` and ``btn_translation_domain``
  The labels of the buttons next to the field. ``false`` hides a button. The
  labels are translated in ``btn_translation_domain``, which defaults to
  ``VivaceAdminBundle``; ``false`` leaves them untranslated. The add button
  only appears if the related admin has a create route and the user may
  create objects there. The list and delete buttons belong to the ``list``
  edit mode that ``ModelListType`` uses.

.. tip::

    To let users sort the selected objects of a multiple ``ModelType``, use
    the ``sortable`` option described in `ChoiceType`_ below.

When the create dialog of the add button is loaded, the jQuery event
``vivace-admin-setup-list-modal`` is triggered on the dialog. After a new
object was saved and the field reloaded, the jQuery event
``vivace-admin-append-form-element`` is triggered on the container of the
field (``#field_container_<id>``). Listen to them to set up your own widgets in
the new content:

.. code-block:: javascript

    jQuery(document).on('vivace-admin-append-form-element', (event) => {
        // event.target is the container of the reloaded field
    });

ModelListType
-------------

``Vivace\AdminBundle\Form\Type\ModelListType`` shows a short description of
the selected object instead of a select list. Its buttons open dialogs to
choose an object in the list of the related admin, to create a new object or
to edit the selected one, and one button removes the selection. Use it for
a to-one association to a model with many objects::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelListType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('category', ModelListType::class, [
                'btn_delete' => false,
            ])
        ;
    }

The related model needs an admin. The description comes from the
``short_object_description`` template and the ``toString()`` method of that
admin. Without a selection, the field shows a placeholder, which you can
change with the ``placeholder`` field description option (see
`FieldDescription Options`_).

The options are:

``btn_add``, ``btn_edit``, ``btn_list``, ``btn_delete`` and ``btn_translation_domain``
  The labels of the buttons. ``false`` hides a button. The labels are
  translated in ``btn_translation_domain`` (default ``VivaceAdminBundle``).
  The list, add and edit buttons only appear if the related admin has the
  route and the user has access to it.

``strict``
  Defaults to ``false``. With ``true``, a submitted identifier that does not
  exist is a form error. With ``false``, it silently clears the field.

ModelAutocompleteType
---------------------

``Vivace\AdminBundle\Form\Type\ModelAutocompleteType`` lets users search the
related objects while they type. The choices are loaded with AJAX from the
datagrid of the related admin, after three characters by default. Use it when
a select list would get too long.

The ``property`` option is required. It names the filter of the related
admin that searches the text the user types. For example, an order belongs to
a customer, and the customer admin has a filter named ``name``::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('customer', ModelAutocompleteType::class, [
                'property' => 'name',
                'minimum_input_length' => 2,
                'placeholder' => 'Search by name or customer number',
            ])
        ;
    }

::

    // src/Admin/CustomerAdmin.php
    use Vivace\AdminBundle\Datagrid\DatagridMapper;

    protected function configureDatagridFilters(DatagridMapper $datagrid): void
    {
        // the filter that searches the autocomplete items
        $datagrid->add('name');
    }

To search several properties, pass a list of filters. They are combined with
``OR``, so an object matches if one of them matches. With
``vivace-project/admin-orm-bundle`` every filter supports this::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('accessories', ModelAutocompleteType::class, [
                'property' => ['sku', 'name'],
                'multiple' => true,
                'required' => false,
                'by_reference' => false,
            ])
        ;
    }

To load the items, the user needs the create or edit permission in the admin
of the form, and the ``list`` permission in the related admin (see
``target_admin_access_action`` below).

The options are:

``property``
  Required. The name of a filter of the related admin, or a list of names.

``callback``
  Defaults to ``null``. A callable that sets up the search instead of the
  filters named in ``property``. It receives the related admin, the
  ``property`` option and the text the user typed. Get the datagrid from the
  admin and set the values of its filters, or change its query::

      // src/Admin/OrderAdmin.php
      use Vivace\AdminBundle\Admin\AdminInterface;
      use Vivace\AdminBundle\Form\FormMapper;
      use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;
      use Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface;

      protected function configureFormFields(FormMapper $form): void
      {
          $form
              ->add('customer', ModelAutocompleteType::class, [
                  'property' => 'name',
                  'callback' => static function (AdminInterface $admin, string $property, string $value): void {
                      $datagrid = $admin->getDatagrid();

                      // only active customers
                      $query = $datagrid->getQuery();
                      \assert($query instanceof ProxyQueryInterface);
                      $queryBuilder = $query->getQueryBuilder();
                      $queryBuilder->andWhere($queryBuilder->getRootAliases()[0].'.active = true');

                      $datagrid->setValue($datagrid->getFilter($property)->getFormName(), null, $value);
                  },
              ])
          ;
      }

  The callback can also choose the filter from the text. When the user types
  ``email: anna@example.com``, the following callback searches the ``email``
  filter instead of ``name``::

      'callback' => static function (AdminInterface $admin, string $property, string $value): void {
          $datagrid = $admin->getDatagrid();

          $parts = explode(':', $value, 2);
          if (2 === \count($parts) && \in_array($parts[0], ['number', 'email'], true)) {
              [$property, $value] = [$parts[0], trim($parts[1])];
          }

          $datagrid->setValue($datagrid->getFilter($property)->getFormName(), null, $value);
      },

``to_string_callback``
  Defaults to ``null``. A callable that returns the label of an object. It
  receives the object and the ``property`` option. Without it, the items of
  the search use the ``toString()`` method of the related admin, and the
  selected objects the ``__toString()`` method of the model::

      'to_string_callback' => static fn (Customer $customer, string $property): string => \sprintf('%s (%s)', $customer->getName(), $customer->getNumber()),

``response_item_callback``
  Defaults to ``null``. A callable that changes each item of the JSON
  response. It receives the admin of the form, the object and the item (an
  array with ``id`` and ``label``) and returns the item::

      'response_item_callback' => static function (AdminInterface $admin, object $customer, array $item): array {
          $item['city'] = $customer->getCity();

          return $item;
      },

``multiple``
  Defaults to ``false``. Set it to ``true`` for a to-many association.

``strict``
  Defaults to ``false``. With ``true``, a submitted identifier that does not
  exist is a form error; with ``false``, it silently clears the field. With
  ``multiple``, unknown identifiers are always a form error.

``placeholder``
  Defaults to ``''``. The text shown when nothing is selected.

``minimum_input_length``
  Defaults to ``3``. The number of characters to type before the items are
  loaded.

``items_per_page``
  Defaults to ``10``. The number of items per AJAX request.

``delay``
  Defaults to ``100``. The milliseconds to wait after the last key press
  before the request is sent.

``cache``
  Defaults to ``false``. ``true`` lets the browser cache the responses.

``url`` and ``route``
  The target of the AJAX requests. ``url`` defaults to ``''``; ``route``
  defaults to ``['name' => 'vivace_admin_retrieve_autocomplete_items',
  'parameters' => []]``. You rarely need to change them.

``req_params``
  Defaults to ``[]``. Additional parameters sent with each request.

``req_param_name_search``, ``req_param_name_page_number`` and ``req_param_name_items_per_page``
  The names of the request parameters with the search text (``q``), the page
  number (``_page``) and the number of items per page (``_per_page``).

``dropdown_auto_width``
  Defaults to ``false``. ``true`` lets the dropdown grow wider than the field
  to fit its content (the ``dropdownAutoWidth`` option of Select2).

``container_css_class``, ``dropdown_css_class`` and ``dropdown_item_css_class``
  Default to ``''``. CSS classes of the Select2 container, of the dropdown and
  of each item in the dropdown.

``safe_label``
  Defaults to ``false``. ``true`` renders the labels as raw HTML. Only use it
  for labels you control, as it allows cross-site scripting otherwise.

``btn_add`` and ``btn_translation_domain``
  The label of the button that opens the create form of the related admin in
  a dialog, and its translation domain (default ``VivaceAdminBundle``).
  ``false`` hides the button.

``attr``
  HTML attributes of the ``select`` element::

      'attr' => ['data-my-custom-variable' => 'my-custom-value'],

``template``
  Defaults to ``@VivaceAdmin/Form/Type/vivace_type_model_autocomplete.html.twig``,
  the template of the widget. To change the format of the items, extend it
  and override its blocks ``vivace_type_model_autocomplete_dropdown_item_format``
  (an item in the dropdown), ``vivace_type_model_autocomplete_selection_format``
  (the selected item) or ``vivace_type_model_autocomplete_ajax_request_parameters``
  (the parameters of the request). The blocks contain JavaScript expressions
  that use the variable ``item``::

      // src/Admin/OrderAdmin.php
      $form
          ->add('customer', ModelAutocompleteType::class, [
              'property' => 'name',
              'template' => 'admin/form/customer_autocomplete.html.twig',
          ])
      ;

  .. code-block:: html+twig

      {# templates/admin/form/customer_autocomplete.html.twig #}
      {% extends '@VivaceAdmin/Form/Type/vivace_type_model_autocomplete.html.twig' %}

      {% block vivace_type_model_autocomplete_selection_format -%}
          jQuery('<b>').text(item.label).prop('outerHTML')
      {%- endblock %}

``target_admin_access_action``
  Defaults to ``list``. The action of the related admin the user needs
  access to for loading the items. With the default, users who may choose a
  customer in an order can also open the list of customers. If they should
  not, map a separate action to a permission of its own in the related admin
  and name it here::

      // src/Admin/OrderAdmin.php
      $form
          ->add('customer', ModelAutocompleteType::class, [
              'property' => 'name',
              'target_admin_access_action' => 'autocomplete',
          ])
      ;

  ::

      // src/Admin/CustomerAdmin.php
      protected function getAccessMapping(): array
      {
          return [
              'autocomplete' => 'AUTOCOMPLETE',
          ];
      }

  With the role security handler, users then need the role
  ``ROLE_ADMIN_CUSTOMER_AUTOCOMPLETE`` (for an admin with the code
  ``admin.customer``) instead of ``ROLE_ADMIN_CUSTOMER_LIST``. See
  :doc:`/reference/security`.

ModelHiddenType
---------------

``Vivace\AdminBundle\Form\Type\ModelHiddenType`` keeps the identifier of the
related object in a hidden field. Use it when the object is set by your own
code or JavaScript, not by the user::

    // src/Admin/OrderItemAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelHiddenType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('product', ModelHiddenType::class)
        ;
    }

The option ``strict`` works as for ``ModelListType``.

ModelReferenceType
------------------

``Vivace\AdminBundle\Form\Type\ModelReferenceType`` is a text field for the
identifier of the related object. The submitted identifier is turned into the
object. The option ``strict`` works as for ``ModelListType``.

AdminType
---------

``Vivace\AdminBundle\Form\Type\AdminType`` embeds the form of the related
object, as its admin configures it. Users then create and edit the related
object together with the main one. It works for to-one associations
(many-to-one and one-to-one); for to-many associations use
`CollectionType for Associations`_.

For example, an order has a delivery address. The address admin defines the
form, and the order form embeds it:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.address:
            class: App\Admin\AddressAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Address, manager_type: orm, label: Addresses, show_in_dashboard: false }

::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\AdminType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('deliveryAddress', AdminType::class, [
                'label' => false,
            ])
        ;
    }

The related model needs an admin. The options are:

``delete``
  Whether a checkbox lets users delete the related object. Added with the
  form mapper, ``AdminType`` defaults to ``false``. The checkbox only appears
  if the user may delete the object.

``delete_options``
  The form type and options of the delete checkbox. Defaults to a
  ``CheckboxType`` with ``required`` and ``mapped`` set to ``false``.

``btn_add``, ``btn_list``, ``btn_delete`` and ``btn_translation_domain``
  The labels of the buttons, as for `ModelType`_. Added with the form mapper,
  ``btn_add`` defaults to ``false``.

``collection_by_reference``
  Defaults to ``true``. Whether a new object that the embedded form creates
  in a collection is added to the collection of the parent object right away.
  In the rows of ``Vivace\Form\Type\CollectionType``, it follows the
  ``by_reference`` option of the collection.

CollectionType for Associations
-------------------------------

``Vivace\Form\Type\CollectionType``, from ``vivace-project/form-extensions``,
edits the objects of a one-to-many or many-to-many association with the form
of their admin. Users add rows, edit them and delete them in the form of the
main object. The related model needs an admin.

For example, the items of an order, edited in a table::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\Form\Type\CollectionType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('items', CollectionType::class, [
                'by_reference' => false,
                'type_options' => [
                    // no delete checkbox in the rows
                    'delete' => false,
                ],
            ], [
                'edit' => 'inline',
                'inline' => 'table',
                'sortable' => 'position',
                'admin_code' => 'admin.order_item',
            ])
        ;
    }

``by_reference`` set to ``false`` makes the form call the adder and remover
methods of the parent object (``addItem()``, ``removeItem()``), so both sides
of the association stay in sync. The fourth argument holds the field
description options ``edit``, ``inline`` and ``sortable``, which choose how
the rows are edited (see `FieldDescription Options`_).

The rows are ``AdminType`` forms. ``type_options`` passes options to them,
for example ``delete`` (whether a row has a delete checkbox; defaults to
``true`` here) and ``delete_options``::

    use Symfony\Component\Form\Extension\Core\Type\HiddenType;

    'type_options' => [
        'delete' => true,
        'delete_options' => [
            // a hidden field instead of the checkbox
            'type' => HiddenType::class,
            'type_options' => [
                'mapped' => false,
                'required' => false,
            ],
        ],
    ],

The other options are:

``btn_add`` and ``btn_translation_domain``
  The label of the add button and its translation domain, which defaults to
  ``VivaceFormBundle``. ``false`` hides the button.

When a row was added with ``edit: inline``, the jQuery event
``vivace.add_element`` is triggered on the container of the field
(``#field_container_<id>``).

.. tip::

    ``required`` set to ``true`` does not require at least one row. ``required``
    set to ``false`` makes the fields of all rows optional as well.

.. tip::

    In a table, check or uncheck a range of checkboxes (for example the
    delete checkboxes) by clicking one of them and then another one, above or
    below it, with the Shift key pressed.

.. caution::

    Users need the ``CREATE`` permission in the admin of the related model to
    add rows, and the ``DELETE`` permission on the object of a row to delete
    it; without them, the add button and the delete checkbox are missing.
    Both permissions are also checked when the form is submitted, so a
    request that adds or removes rows without them is denied. The ``EDIT``
    permission of the related admin is not checked for the existing rows.
    See :doc:`/reference/security`.

CollectionType for Other Collections
------------------------------------

For collections that are not associations with an admin, such as a list of
strings or of embedded forms, use Symfony's ``CollectionType``. The form
mapper replaces it with ``Vivace\AdminBundle\Form\Type\CollectionType``, which
renders it for the admin and adds:

* a button to add an entry if ``allow_add`` is ``true``;
* a button to delete an entry if ``allow_delete`` is ``true``.

::

    // src/Admin/ProductAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\CollectionType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Form\FormMapper;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('keywords', CollectionType::class, [
                'entry_type' => TextType::class,
                'allow_add' => true,
                'allow_delete' => true,
            ])
        ;
    }

The add and delete buttons dispatch these DOM events on the element of the
collection; they bubble up to the document:

``vivace-admin-append-form-element`` and ``vivace-collection-item-added``
  After an entry was added. ``event.detail.item`` is the new entry.

``vivace-collection-item-deleted``
  Before an entry is removed. ``event.detail.item`` is the entry.

``vivace-collection-item-deleted-successful``
  After an entry was removed.

.. code-block:: javascript

    document.addEventListener('vivace-collection-item-added', (event) => {
        // set up a widget in the new entry
        console.log(event.detail.item);
    });

ChoiceFieldMaskType
-------------------

``Vivace\AdminBundle\Form\Type\ChoiceFieldMaskType`` is a choice field that
shows only the fields that belong to the selected choice and hides the
others. The ``map`` option lists the fields for each choice value. For
example, a customer is a business or a private person, and each has fields
of its own::

    // src/Admin/CustomerAdmin.php
    use App\Enum\CustomerType;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ChoiceFieldMaskType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('type', ChoiceFieldMaskType::class, [
                'choices' => CustomerType::cases(),
                'choice_value' => static fn (?CustomerType $type): ?string => $type?->value,
                'choice_label' => static fn (CustomerType $type): string => $type->label(),
                'map' => [
                    CustomerType::Business->value => ['companyName', 'contactPerson', 'vatNumber'],
                    CustomerType::Private->value => ['firstName', 'lastName'],
                ],
            ])
            ->add('companyName', null, ['required' => false])
            ->add('contactPerson', null, ['required' => false])
            ->add('vatNumber', null, ['required' => false])
            ->add('firstName', null, ['required' => false])
            ->add('lastName', null, ['required' => false])
        ;
    }

``map``
  Defaults to ``[]``. The names of the fields to show, indexed by the value of
  the choice. Fields that appear in the map but not under the selected value
  are hidden. Fields that are not in the map are always shown.

The hidden fields lose their ``required`` attribute in the browser, but they
are still submitted and validated. Make them optional in the form, and
validate them depending on the choice, for example with a validation group
or the ``When`` constraint.

TemplateType
------------

``Vivace\AdminBundle\Form\Type\TemplateType`` renders a Twig template between
the fields of the form. It is not mapped to the model. The ``template`` option
is required; ``parameters`` passes variables to the template, which also
receives the admin in ``admin``, the edited object in ``object`` and the
field description in ``field_description``. See
:doc:`/reference/action_create_edit` for an example.

.. _form_types_fielddescription_options:

FieldDescription Options
------------------------

The fourth argument of ``FormMapper::add()`` holds the options of the field
description: how the admin treats the field, as opposed to the form options
of the third argument::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\AdminType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('deliveryAddress', AdminType::class, [], [
                'admin_code' => 'admin.address',
            ])
        ;
    }

``admin_code``
  The code of the admin that manages the related model, usually its service
  id. Without it, the default admin of the model's class is used. Set it when
  several admins manage the same model.

``edit``
  How related objects are edited: ``standard`` (default), ``inline`` (the
  forms of the related admin are embedded in the page, used with
  ``Vivace\Form\Type\CollectionType``), ``list`` (set by ``ModelListType``) or
  ``admin`` (set by ``AdminType``).

``inline``
  With ``edit: inline``: ``table`` shows the rows of a collection as a table,
  ``natural`` (default) shows each row in a box of its own, with the form
  groups of the related admin as tabs.

``sortable``
  With ``edit: inline``: the name of a field of the related admin that holds
  the position of each row. Users then sort the rows by drag and drop, and the
  field is filled with the position, starting at 1.

``limit``
  The maximum number of rows of a collection. The add button disappears when
  the limit is reached.

``link_parameters``
  Parameters added to the URLs of the related admin that the buttons open,
  for example to preset a value in the create form.

``placeholder``
  With ``ModelListType``: the text shown without a selection. It is translated
  in the ``VivaceAdminBundle`` domain and defaults to
  ``short_object_description_placeholder``.

``role``
  Adds the field only if the user is granted this role or permission.

The persistence bundle may support more options; see the documentation of
`vivace-project/admin-orm-bundle`_.

Options of Symfony Types
------------------------

General
~~~~~~~

You can use all `options of the form type`_ to customize the fields. For
example, ``label`` set to ``false`` hides the label, and ``help`` shows a text
below the field::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->with('Sales')
                ->add('price', null, [
                    'help' => 'List price without VAT.',
                ])
                ->add('notes', null, [
                    'label' => false,
                ])
            ->end()
        ;
    }

ChoiceType
~~~~~~~~~~

The admin adds the ``sortable`` option to Symfony's ``ChoiceType`` and to the
types based on it, such as ``EntityType``, ``EnumType`` and ``ModelType``.
With ``sortable`` set to ``true``, a multiple choice that is not expanded
becomes a Select2 field in which users drag the selected choices into an
order. The values are submitted in that order::

    // src/Admin/ArticleAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
    use Vivace\AdminBundle\Form\FormMapper;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('languages', ChoiceType::class, [
                'choices' => ['German' => 'de', 'French' => 'fr', 'Italian' => 'it'],
                'multiple' => true,
                'sortable' => true,
            ])
        ;
    }

The labels of the choices must be unique.

Other Form Types
----------------

``vivace-project/form-extensions``, which the admin requires, provides more
form types, such as date and time pickers (``DatePickerType``,
``DateTimePickerType``), date ranges (``DateRangeType``,
``DateRangePickerType``) and ``BooleanType``. See the documentation of
`vivace-project/form-extensions`_.

Customizing the Widgets
-----------------------

Every type has a block prefix for form themes. The admin types use the
prefixes ``vivace_type_model``, ``vivace_type_model_list``,
``vivace_type_model_autocomplete``, ``vivace_type_model_hidden``,
``vivace_type_model_reference``, ``vivace_type_admin``,
``vivace_type_native_collection``, ``vivace_type_choice_field_mask`` and
``vivace_type_template``; ``Vivace\Form\Type\CollectionType`` uses
``vivace_type_collection``. Override a block such as
``vivace_type_model_list_widget`` in a form theme of your own and register
it in the ``templates.form_theme`` option of the configuration. See
:doc:`/reference/templates`.

.. _`Symfony form type`: https://symfony.com/doc/current/reference/forms/types.html
.. _`property path`: https://symfony.com/doc/current/components/property_access.html
.. _`options of the form type`: https://symfony.com/doc/current/reference/forms/types/form.html
.. _`vivace-project/admin-orm-bundle`: https://github.com/vivace-project/admin-orm-bundle
.. _`vivace-project/form-extensions`: https://github.com/vivace-project/form-extensions
