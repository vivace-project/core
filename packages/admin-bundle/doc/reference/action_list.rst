The List Action
===============

The list page shows the objects of an admin in a table, one row per object,
with pagination, sorting, filters and batch actions. This page explains how to
configure the columns of the list, the query behind it and the filters that
let users narrow it down.

Basic Configuration
-------------------

These global options change the list pages of all admins:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            # what the buttons of the actions column show: "text", "icon" or "all"
            list_action_button_content: all
            # the number of page links in the pager (null: 25, the default of the admins)
            pager_links: ~
        # show the button to switch to the mosaic view
        show_mosaic_button: true

        templates:
            list: '@VivaceAdmin/CRUD/list.html.twig'
            action: '@VivaceAdmin/CRUD/action.html.twig'
            select: '@VivaceAdmin/CRUD/list__select.html.twig'
            batch: '@VivaceAdmin/CRUD/list__batch.html.twig'
            inner_list_row: '@VivaceAdmin/CRUD/list_inner_row.html.twig'
            outer_list_rows_list: '@VivaceAdmin/CRUD/list_outer_rows_list.html.twig'
            outer_list_rows_mosaic: '@VivaceAdmin/CRUD/list_outer_rows_mosaic.html.twig'
            base_list_field: '@VivaceAdmin/CRUD/base_list_field.html.twig'
            short_object_description: '@VivaceAdmin/Helper/short-object-description.html.twig'
            pager_links: '@VivaceAdmin/Pager/links.html.twig'
            pager_results: '@VivaceAdmin/Pager/results.html.twig'

The values shown are the defaults. See :doc:`/reference/templates` to replace
the templates for all admins or for a single one.

Routes
------

Every admin has a ``list`` route. To disable the list of an admin, remove the
route in its ``configureRoutes()`` method (see :doc:`/reference/routing`)::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class ProductAdmin extends AbstractAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            // the admin no longer has a list page, and the dashboard and the
            // menu no longer link to it
            $collection->remove('list');
        }
    }

Configuring the Columns
-----------------------

The ``configureListFields()`` method of the admin defines the columns of the
list. The ``ListMapper`` it receives has two methods to add a column:

* ``add(string $name, ?string $type = null, array $fieldDescriptionOptions = [])``
  adds a column;
* ``addIdentifier()`` takes the same arguments and turns the value of the
  column into a link to the object.

The first argument is the property of the model. When you leave out the type,
the persistence bundle guesses it from the mapping of the property (with
Doctrine ORM, a ``string`` column becomes ``string``, a ``boolean`` column
``boolean``, a many-to-one association ``many_to_one`` and so on). The types
are the ``TYPE_*`` constants of
``Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface``; see
:doc:`/reference/field_types` for the list and the options of each type::

    // src/Admin/ProductAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

    final class ProductAdmin extends AbstractAdmin
    {
        protected function configureListFields(ListMapper $list): void
        {
            $list
                // a link to the object
                ->addIdentifier('name')

                // the type is guessed from the mapping of the property
                ->add('sku', null, ['label' => 'SKU'])

                // a type and the options of this type
                ->add('price', FieldDescriptionInterface::TYPE_CURRENCY, [
                    'currency' => 'CHF',
                ])

                // a property of a related object
                ->add('category.name')

                // the buttons of each row
                ->add(ListMapper::NAME_ACTIONS, null, [
                    'actions' => [
                        'show' => [],
                        'edit' => [],
                        'delete' => [],
                    ],
                ])
            ;
        }
    }

The names of the columns must be unique within the list. The column of the
batch checkboxes (``ListMapper::NAME_BATCH``) and the column to select an
object in the dialog of a ``ModelListType`` field (``ListMapper::NAME_SELECT``)
are added by the admin itself; you don't add them to the list.

Column Options
~~~~~~~~~~~~~~

These options apply to every column, whatever its type:

``label``
    The title of the column. By default, the label translator strategy of the
    admin creates it from the name of the property. ``false`` shows no title.

``translation_domain``
    The translation domain of the label; ``false`` disables the translation.
    The default is the translation domain of the admin.

``template``
    The Twig template that renders the cell (see `Custom Templates for a
    Column`_).

``accessor``
    How to read the value: a property path or the name of a method (a
    string), or a callable that receives the object and returns the value.

``associated_property``
    For associations: the property path, or a callable that receives the
    related object, to display a related object as a string. Without it, the
    related object must implement ``__toString()``.

``sortable``
    ``false`` disables sorting by this column.

``sort_field_mapping`` and ``sort_parent_association_mappings``
    The field (and the associations to it) the column sorts by. With
    ``associated_property``, the column sorts by this property by default.

``role``
    Shows the column only to users who are granted this role (a string).
    The check goes through the security handler of the admin, so the option
    has no effect with the ``vivace.admin.security.handler.noop`` handler.

``virtual_field``
    ``true`` for a column that has no property in the model (see
    `Displaying Values That Are Not Properties`_).

``identifier``
    ``true`` turns the value into a link to the object; ``addIdentifier()``
    sets it for you.

``route``
    The route of the link of an identifier column or of a related object, as
    an array with the keys ``name`` and ``parameters`` (see `Links to the
    Object`_).

``editable``
    ``true`` lets users change the value in the list (see `Editable
    Columns`_).

``header_style``, ``header_class``, ``row_align``, ``label_icon``, ``collapse``
    Change how the column looks (see `Visual Options`_).

For example, a column that shows the name of each related category and sorts
by the weight of the categories::

    // src/Admin/ProductAdmin.php
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('categories', null, [
                'associated_property' => 'name',
                'sort_field_mapping' => ['fieldName' => 'weight'],
            ])
            ->add('description', null, [
                // reads the value through the method getShortDescription()
                'accessor' => 'shortDescription',
            ])
            ->add('internalNotes', null, [
                'role' => 'ROLE_ADMIN_PRODUCT_NOTES',
            ])
        ;
    }

Links to the Object
~~~~~~~~~~~~~~~~~~~

The value of an identifier column links to the page given by the
``default_admin_route`` option, ``show`` by default. Columns of related
objects (many-to-one, one-to-many and the other associations) link to the
same page of the admin of the related object. The link appears only when the
admin has this route and the user may access it; otherwise the value is shown
as plain text.

Use the ``route`` option to link a column to another page of the admin:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            # the page that identifier columns link to, for all admins
            default_admin_route: edit

::

    // src/Admin/OrderAdmin.php
    protected function configureListFields(ListMapper $list): void
    {
        $list
            // the number links to the edit page of the order
            ->addIdentifier('number', null, [
                'route' => ['name' => 'edit'],
            ])
            // the customer links to the show page of the customer
            ->add('customer', null, [
                'route' => ['name' => 'show'],
            ])
        ;
    }

The Actions Column
~~~~~~~~~~~~~~~~~~

The column named ``ListMapper::NAME_ACTIONS`` shows buttons for each row; its
type is ``ListMapper::TYPE_ACTIONS``, which the mapper sets for you. Its
``actions`` option lists the buttons. The admin bundle ships the templates of
the ``show``, ``edit``, ``delete`` and ``history`` buttons; each of them only
appears when the admin has the route and the user may use it on the object.
The key ``link_parameters`` adds parameters to the URL of the button::

    // src/Admin/ProductAdmin.php
    protected function configureListFields(ListMapper $list): void
    {
        $list
            // ...
            ->add(ListMapper::NAME_ACTIONS, null, [
                'actions' => [
                    'show' => [],
                    'edit' => [
                        'link_parameters' => ['full' => true],
                    ],
                    'delete' => [],
                ],
            ])
        ;
    }

Without the ``template`` key, an action ``foo`` is rendered with the template
``@VivaceAdmin/CRUD/list__action_foo.html.twig``. For an action of your own,
give its template. The template receives the ``admin``, the ``object`` of the
row and the options of the action as ``actions``:

::

    // src/Admin/OrderAdmin.php
    protected function configureListFields(ListMapper $list): void
    {
        $list
            // ...
            ->add(ListMapper::NAME_ACTIONS, null, [
                'actions' => [
                    'show' => [],
                    'edit' => [],
                    'delivery_note' => [
                        'template' => 'admin/order/list__action_delivery_note.html.twig',
                    ],
                ],
            ])
        ;
    }

.. code-block:: html+twig

    {# templates/admin/order/list__action_delivery_note.html.twig #}
    {% if admin.hasRoute('delivery_note') and admin.hasAccess('deliveryNote', object) %}
        <a href="{{ admin.generateObjectUrl('delivery_note', object) }}" class="btn btn-sm btn-default">
            <i class="fas fa-print" aria-hidden="true"></i>
            {{ 'Delivery note'|trans }}
        </a>
    {% endif %}

The route ``delivery_note`` and the access to it are your own; see
:doc:`/reference/routing` and :doc:`/reference/security`. ``btn btn-sm
btn-default`` are the Bootstrap 3 classes of the default layout; with
`vivace-project/adminlte-theme-bundle`_, which uses Bootstrap 5, a button of
your own uses the Bootstrap 5 classes (for example ``btn btn-sm
btn-outline-secondary``).

The ``list_action_button_content`` option decides what the buttons of the
shipped actions show:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            # "text", "icon" or "all" (the default)
            list_action_button_content: icon

With ``icon``, the label stays in the ``title`` of the button and in a text
for screen readers.

Editable Columns
~~~~~~~~~~~~~~~~

With the ``editable`` option, users who may edit the object change the value
of a column directly in the list: a click on the value opens a small form,
and the admin saves the object when the form is sent. The admin validates the
object before it saves it and calls the ``preUpdate()`` and ``postUpdate()``
hooks of the admin and its extensions (see :doc:`/reference/saving_hooks`).

The columns of these types can be editable: ``boolean``, ``choice``,
``enum``, ``string``, ``textarea``, ``html``, ``email``, ``url``,
``integer``, ``float``, ``currency`` and ``percent``. The ``choice`` and
``enum`` columns need a ``choices`` option, which maps each value to its
label; a value that is not one of the choices is refused::

    // src/Admin/OrderAdmin.php
    use App\Enum\OrderStatus;
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('active', null, ['editable' => true])
            ->add('stock', null, ['editable' => true])
            ->add('status', FieldDescriptionInterface::TYPE_ENUM, [
                'editable' => true,
                // a backed enum: the submitted value becomes the enum case
                'class' => OrderStatus::class,
                'choices' => [
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'shipped' => 'Shipped',
                ],
            ])
            ->add('tags', FieldDescriptionInterface::TYPE_CHOICE, [
                'editable' => true,
                // a list of values, edited as a list of checkboxes
                'multiple' => true,
                'choices' => [
                    'new' => 'New',
                    'sale' => 'On sale',
                    'eco' => 'Eco',
                ],
            ])
        ;
    }

.. note::

    The ``choices`` of a list column map the value to the label
    (``'paid' => 'Paid'``), the opposite of the ``choices`` option of
    Symfony's ``ChoiceType`` form type.

The admin converts the submitted string into the value of the property for
``enum`` columns whose ``class`` option is a backed enum and for ``choice``
columns of an association whose ``class`` option is the related model. For
any other value, give a
`Symfony data transformer`_ in the ``data_transformer`` option. Its
``reverseTransform()`` method receives the submitted string and returns the
value for the setter of the model. For example, for a property that holds a
``Money`` value object of your own::

    // src/Admin/ProductAdmin.php
    use App\Form\DataTransformer\MoneyToStringTransformer;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('price', FieldDescriptionInterface::TYPE_STRING, [
                'editable' => true,
                'data_transformer' => new MoneyToStringTransformer('CHF'),
            ])
        ;
    }

Visual Options
~~~~~~~~~~~~~~

These options change how a column looks without a template of your own:

``header_style``
    The CSS of the header cell (``style`` attribute).

``header_class``
    The CSS classes of the header cell.

``row_align``
    The alignment of the value in the cells (``left``, ``center``, ``right``).

``label_icon``
    An icon in front of the label, as CSS classes (``fas fa-thumbs-up``).

``collapse``
    ``true`` shortens long values and adds a "Read more" link. An array
    changes the height in pixels and the texts of the links: ``height``
    (default 40), ``more`` and ``less``.

::

    // src/Admin/ProductAdmin.php
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('id', null, [
                'header_style' => 'width: 5%; text-align: center',
                'row_align' => 'center',
            ])
            ->add('name', null, [
                'header_style' => 'width: 35%',
            ])
            ->add('description', null, [
                'collapse' => [
                    'height' => 60,
                    'more' => 'Show the full description',
                    'less' => 'Show less',
                ],
            ])
            ->add('upvotes', null, [
                // only the icon, no text
                'label' => false,
                'label_icon' => 'fas fa-thumbs-up',
            ])
            ->add(ListMapper::NAME_ACTIONS, null, [
                'header_class' => 'text-right',
                'row_align' => 'right',
                'actions' => ['edit' => []],
            ])
        ;
    }

Displaying Values That Are Not Properties
-----------------------------------------

A column doesn't have to be a mapped property of the model:

* The dot notation reads a property of a related object
  (``address.city``). This works along to-one associations; for a collection,
  use ``associated_property`` instead.
* A getter of the model works like a property. ``fullName`` reads
  ``getFullName()``; such a column has the type ``string`` unless you give
  another one, and it can't be sorted.
* The ``accessor`` option reads the value with a callable.
* A *virtual field* has no value at all (``virtual_field`` set to ``true``).
  Combine it with a template of your own, which reads what it needs from
  ``object``.

::

    // src/Entity/Customer.php
    public function getFullName(): string
    {
        return $this->givenName.' '.$this->familyName;
    }

::

    // src/Admin/CustomerAdmin.php
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('fullName')
            ->add('address.street')
            ->add('address.city')
            ->add('picture', FieldDescriptionInterface::TYPE_STRING, [
                'virtual_field' => true,
                'label' => false,
                'template' => 'admin/customer/list_picture.html.twig',
            ])
        ;
    }

Custom Templates for a Column
-----------------------------

The ``template`` option renders a column with a template of your own. Extend
the ``base_list_field`` template of the admin and override its ``field``
block. The block has access to the ``object`` of the row, its ``value`` for
the column, the ``field_description`` and the ``admin``:

::

    // src/Admin/ProductAdmin.php
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('stock', null, [
                'template' => 'admin/product/list_stock.html.twig',
            ])
        ;
    }

.. code-block:: html+twig

    {# templates/admin/product/list_stock.html.twig #}
    {% extends get_admin_template('base_list_field', admin.code) %}

    {% block field %}
        {% if object.lowOnStock %}
            <strong title="{{ 'Low stock'|trans }}">{{ value }}</strong>
        {% else %}
            {{ value }}
        {% endif %}
    {% endblock %}

Extending ``base_list_field`` keeps the table cell, the link of identifier
columns and the inline editing of editable columns.

The inline editor reads its settings from the data attributes of the
``field_span_attributes`` block, for example the choices from
``data-source``. If your template sets such an attribute to a list or an
object, encode it as JSON with Twig's ``json_encode`` filter, as the
templates of the bundle do. The editor only parses JSON and takes any other
value, such as a JavaScript literal like ``[{value: 0, text: 'no'}]``, as
plain text, so a select would offer no choices.

Customizing the Query
---------------------

The ``configureQuery()`` method of the admin changes the query of the list.
The same query serves the export, the batch actions and the dashboard blocks
of the admin, so a condition you add here applies to all of them. With
Doctrine ORM, the query is a ``Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface``
that gives access to the query builder::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface as ORMProxyQueryInterface;

    protected function configureQuery(ProxyQueryInterface $query): ProxyQueryInterface
    {
        $query = parent::configureQuery($query);

        \assert($query instanceof ORMProxyQueryInterface);
        $queryBuilder = $query->getQueryBuilder();
        $rootAlias = current($queryBuilder->getRootAliases());

        // archived products never show up in the admin
        $queryBuilder
            ->andWhere($rootAlias.'.archived = :archived')
            ->setParameter('archived', false);

        return $query;
    }

Sorting and Pagination
----------------------

The ``configureDefaultSortValues()`` method sets the sort order and the page
size the list starts with. All keys are optional::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Datagrid\DatagridInterface;

    protected function configureDefaultSortValues(array &$sortValues): void
    {
        // the field to sort by; a field of a related object as "customer.name"
        $sortValues[DatagridInterface::SORT_BY] = 'orderDate';

        // "ASC" (the default) or "DESC"
        $sortValues[DatagridInterface::SORT_ORDER] = 'DESC';

        // the number of objects per page (default 25)
        $sortValues[DatagridInterface::PER_PAGE] = 50;

        // the page to start with (default 1)
        $sortValues[DatagridInterface::PAGE] = 1;
    }

Users then sort by a column with a click on its header and pick the page
size below the list (10, 25, 50, 100, 250 or the size you configured).

The column to sort by comes with the request, as the parameter
``filter[_sort_by]`` of the list URL, or from the persisted filters. The list
only accepts a column of the list or the default sort field from
``configureDefaultSortValues()``; for any other field it ignores the
parameter and sorts by the default field, because the order of the rows would
reveal the values of a field the list does not show. To sort by such a field,
for example in a link of your own, add it to the list, or set the sort field
in ``configureFilterParameters()`` of the admin, which is not limited.

The list sorts by one column at a time. With Doctrine ORM, the orderings you
add in ``configureQuery()`` follow the column the user sorts by, and the
identifier of the model always comes last, so the order of the rows is
stable::

    // src/Admin/OrderAdmin.php
    protected function configureQuery(ProxyQueryInterface $query): ProxyQueryInterface
    {
        $query = parent::configureQuery($query);

        \assert($query instanceof ORMProxyQueryInterface);
        $queryBuilder = $query->getQueryBuilder();
        $rootAlias = current($queryBuilder->getRootAliases());

        // orders of the same date are sorted by their number
        $queryBuilder->addOrderBy($rootAlias.'.number', 'ASC');

        return $query;
    }

The default pager counts all results to show the number of pages. For large
tables, the simple pager avoids this count: it only knows whether there is a
next page. Choose it with the ``pager_type`` attribute of the admin's tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.log_entry:
            class: App\Admin\LogEntryAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\LogEntry, manager_type: orm, label: Log, pager_type: simple }

Filters
-------

The ``configureDatagridFilters()`` method adds the filters of the list. Each
filter narrows down the list by one property. As with the columns, the
persistence bundle guesses the filter type from the mapping when you leave
it out; the filter types of Doctrine ORM are described in the documentation
of `vivace-project/admin-orm-bundle`_::

    // src/Admin/CustomerAdmin.php
    use Vivace\AdminBundle\Datagrid\DatagridMapper;

    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter
            ->add('name')
            ->add('email')
            ->add('address.city')
        ;
    }

The ``add()`` method takes the name of the property, the filter type, the
options of the filter and the options of the field description (for example
``role``, which shows the filter only to users with this role).

Showing and Hiding Filters
~~~~~~~~~~~~~~~~~~~~~~~~~~

An inactive filter is hidden; users show it with the "Filters" button of the
list. The ``show_filter`` option changes this:

* ``null`` (default): the filter is shown when it is active, and users can
  show it;
* ``true``: the filter is always shown;
* ``false``: users can't show the filter. It still filters when its value
  comes from the URL or from the default filter values.

Most filters have an operator next to the value, for example "contains" or
"is not equal". The operator is hidden by default and appears with the
"Advanced filters" button. For the filters whose operator type is an option
(with Doctrine ORM: the choice, boolean, model, callback and similar filters),
``operator_type`` replaces the form type of the operator; ``HiddenType``
removes it. The ``advanced_filter`` option set to ``false`` keeps a filter
out of the advanced filters; when no filter has advanced filters, the button
disappears::

    // src/Admin/CustomerAdmin.php
    use App\Enum\CustomerType;
    use Symfony\Component\Form\Extension\Core\Type\EnumType;
    use Symfony\Component\Form\Extension\Core\Type\HiddenType;
    use Vivace\AdminORMBundle\Filter\ChoiceFilter;

    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter
            ->add('name', null, [
                'show_filter' => true,
            ])
            ->add('type', ChoiceFilter::class, [
                'operator_type' => HiddenType::class,
                'advanced_filter' => false,
                'field_type' => EnumType::class,
                'field_options' => ['class' => CustomerType::class],
            ])
        ;
    }

Default Filter Values
~~~~~~~~~~~~~~~~~~~~~

The ``configureDefaultFilterValues()`` method sets the filters the list
starts with. Each filter gets a ``value`` and, optionally, a ``type``: the
operator. The operators are constants of the operator form types in
``Vivace\AdminBundle\Form\Type\Operator`` (``StringOperatorType``,
``NumberOperatorType``, ``DateOperatorType``, ``DateRangeOperatorType``,
``EqualOperatorType`` and ``ContainsOperatorType``). Without a type, each
filter uses its default operator, for example "contains" for text::

    // src/Admin/CustomerAdmin.php
    use Vivace\AdminBundle\Form\Type\Operator\StringOperatorType;
    use Vivace\Form\Type\BooleanType;

    protected function configureDefaultFilterValues(array &$filterValues): void
    {
        $filterValues['name'] = [
            'type' => StringOperatorType::TYPE_STARTS_WITH,
            'value' => 'A',
        ];

        // the boolean filters take BooleanType::TYPE_YES (1) or TYPE_NO (2),
        // not true or false
        $filterValues['active'] = [
            'value' => BooleanType::TYPE_YES,
        ];
    }

The same values travel in the URL of the list, so a link can open the list
with filters: ``/admin/app/customer/list?filter[active][value]=1``.

Because the method runs for every request, the default values can depend on
the user. Here, users without ``ROLE_SALES_MANAGER`` start with their own
customers::

    // src/Admin/CustomerAdmin.php
    use App\Entity\User;
    use Symfony\Bundle\SecurityBundle\Security;
    use Vivace\AdminBundle\Form\Type\Operator\EqualOperatorType;

    final class CustomerAdmin extends AbstractAdmin
    {
        public function __construct(
            private readonly Security $security,
        ) {
        }

        protected function configureDefaultFilterValues(array &$filterValues): void
        {
            $user = $this->security->getUser();

            if ($user instanceof User && !$this->security->isGranted('ROLE_SALES_MANAGER')) {
                $filterValues['accountManager'] = [
                    'type' => EqualOperatorType::TYPE_EQUAL,
                    'value' => $user->getId(),
                ];
            }
        }
    }

.. caution::

    Users can remove default filter values. To keep objects away from users,
    restrict the query in ``configureQuery()`` or use the
    :doc:`security handlers </reference/security>`.

Callback Filter
~~~~~~~~~~~~~~~

With Doctrine ORM, the ``Vivace\AdminORMBundle\Filter\CallbackFilter`` runs a
callable of your own, for example to search several properties at once. The
callable receives the query, the alias of the model, the field name and the
submitted ``Vivace\AdminBundle\Filter\Model\FilterData``, and returns whether
it filtered::

    // src/Admin/CustomerAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Filter\Model\FilterData;
    use Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminORMBundle\Filter\CallbackFilter;

    final class CustomerAdmin extends AbstractAdmin
    {
        protected function configureDatagridFilters(DatagridMapper $filter): void
        {
            $filter
                ->add('fullText', CallbackFilter::class, [
                    'label' => 'Search',
                    'callback' => $this->filterFullText(...),
                    'field_type' => TextType::class,
                ])
            ;
        }

        private function filterFullText(ProxyQueryInterface $query, string $alias, string $field, FilterData $data): bool
        {
            if (!$data->hasValue()) {
                return false;
            }

            // a parameter name of its own, as several filters share the query
            $parameter = 'full_text_'.$query->getUniqueParameterId();

            // andWhere() keeps the conditions of the other filters
            $query->getQueryBuilder()
                ->andWhere(\sprintf(
                    '%1$s.name LIKE :%2$s OR %1$s.email LIKE :%2$s OR %1$s.city LIKE :%2$s',
                    $alias,
                    $parameter
                ))
                ->setParameter($parameter, '%'.$data->getValue().'%');

            return true;
        }
    }

The operator of a callback filter is hidden by default. To let users choose
one, give an ``operator_type`` and read the chosen operator with
``$data->getType()`` or ``$data->isType()``::

    // src/Admin/CustomerAdmin.php
    use Vivace\AdminBundle\Form\Type\Operator\EqualOperatorType;

    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter
            ->add('customerNumber', CallbackFilter::class, [
                'callback' => $this->filterNumber(...),
                'operator_type' => EqualOperatorType::class,
            ])
        ;
    }

    private function filterNumber(ProxyQueryInterface $query, string $alias, string $field, FilterData $data): bool
    {
        if (!$data->hasValue()) {
            return false;
        }

        $operator = $data->isType(EqualOperatorType::TYPE_NOT_EQUAL) ? '!=' : '=';
        $parameter = 'number_'.$query->getUniqueParameterId();

        $query->getQueryBuilder()
            ->andWhere(\sprintf('%s.number %s :%s', $alias, $operator, $parameter))
            ->setParameter($parameter, $data->getValue());

        return true;
    }

The Mosaic View
---------------

Next to the table, the list has a mosaic view: a grid of tiles with a
picture, a title and a description. Users switch between the views with the
buttons above the list; the admin remembers the choice in the session. The
tiles come from the ``getObjectMetadata()`` method of the admin, which returns
a ``Vivace\AdminBundle\Object\Metadata``; by default it only has the title
(``toString()`` of the object) and shows the image of the
``mosaic_background`` option::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Object\Metadata;
    use Vivace\AdminBundle\Object\MetadataInterface;

    public function getObjectMetadata(object $object): MetadataInterface
    {
        return new Metadata(
            $object->getName(),
            \sprintf('CHF %s, %d in stock', $object->getPrice(), $object->getStock()),
            $object->getPictureUrl(),
        );
    }

The ``show_mosaic_button`` option hides the button for all admins; the tag
attribute of the same name overrides it for one admin:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        # no mosaic view, unless an admin's tag asks for it
        show_mosaic_button: false

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.product:
            class: App\Admin\ProductAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Product, manager_type: orm, label: Products, show_mosaic_button: true }

Selecting a Range of Rows
-------------------------

.. tip::

    To select several rows for a batch action, check the box of one row,
    then hold Shift and check the box of another row, above or below it: the
    rows in between are checked as well. Unchecking with Shift unchecks the
    rows in between.

.. _`Symfony data transformer`: https://symfony.com/doc/current/form/data_transformers.html
.. _`vivace-project/admin-orm-bundle`: https://github.com/vivace-project/admin-orm-bundle
.. _`vivace-project/adminlte-theme-bundle`: https://github.com/vivace-project/adminlte-theme-bundle
