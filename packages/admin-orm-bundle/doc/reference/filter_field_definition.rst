Filters
=======

The filters of an admin appear above its list and narrow it down. You define
them in the ``configureDatagridFilters()`` method of the admin class. This page
describes the filter classes that VivaceAdminORMBundle provides for Doctrine
entities; how the admin displays filters (``show_filter``,
``advanced_filter``, the global search) is part of the documentation of
`VivaceAdminBundle`_.

Adding Filters
--------------

``DatagridMapper::add()`` takes up to four arguments:

#. the name of the field. A dot separates the properties of related entities
   and embedded objects (``customer.name``, ``address.city``);
#. the filter class, or ``null`` to let the bundle guess it from the Doctrine
   mapping;
#. the options of the filter (see below);
#. the options of the field description.

::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;

    final class PostAdmin extends AbstractAdmin
    {
        protected function configureDatagridFilters(DatagridMapper $filter): void
        {
            $filter
                ->add('title')
                ->add('enabled')
                ->add('tags', null, [
                    'field_options' => ['expanded' => true, 'multiple' => true],
                ]);
        }
    }

How a Filter Is Rendered
------------------------

A filter is a small form of two fields: an operator ("contains", "greater
than", "between", ...) and the value. These options of every filter configure
them:

* ``field_type`` and ``field_options``: the form type of the value and its
  options;
* ``operator_type`` and ``operator_options``: the form type of the operator and
  its options. Filters with a single meaning (a boolean, a callback) use
  Symfony's ``HiddenType`` here. The filters of strings, numbers, counts,
  dates and string lists have a fixed operator type and ignore these options;
* ``label``: the label of the filter;
* ``field_name``: the property the filter queries, if it differs from the name
  of the filter.

The operator types are in the namespace
``Vivace\AdminBundle\Form\Type\Operator``: ``StringOperatorType``,
``NumberOperatorType``, ``DateOperatorType``, ``DateRangeOperatorType``,
``EqualOperatorType`` and ``ContainsOperatorType``.

Guessed Filters
---------------

When you pass ``null`` as filter class, the bundle chooses the filter from the
Doctrine type of the property:

* ``BooleanFilter`` for ``boolean``;
* ``DateFilter`` for ``date`` and ``date_immutable``;
* ``DateTimeFilter`` for ``datetime``, ``datetime_immutable``, ``datetimetz``,
  ``datetimetz_immutable`` and ``vardatetime``;
* ``TimeFilter`` for ``time`` and ``time_immutable``;
* ``NumberFilter`` for ``decimal`` and ``float``, and with Symfony's
  ``IntegerType`` as value field for ``integer``, ``bigint`` and ``smallint``;
* ``StringFilter`` for ``string``, ``text`` and every type not listed here;
* ``ChoiceFilter`` with Symfony's ``EnumType`` for a column mapped to a PHP
  enum;
* ``ModelFilter`` with Symfony's ``EntityType`` for an association;
* ``UidFilter`` for ``uuid`` and ``ulid``.

The options you pass are merged with the guessed ones.

Available Filters
-----------------

All filters are in the namespace ``Vivace\AdminORMBundle\Filter``.

``BooleanFilter``
    Yes or no, with ``Vivace\Form\Type\BooleanType`` as value field.
``CallbackFilter``
    Applies a callable of your own, see `Callback Filters`_.
``ChoiceFilter``
    One or several values of a list, with the operators "is equal to" and "is
    not equal to". Set ``field_type`` (``ChoiceType`` or ``EnumType``) and its
    choices.
``ClassFilter``
    The class of an entity in an inheritance hierarchy.
``CountFilter``
    The number of related entities of a collection, with the operators of a
    number.
``DateFilter``, ``DateTimeFilter``, ``TimeFilter``
    A date, a date and time or a time, with the operators "=", ">", ">=", "<"
    and "<=".
``DateRangeFilter``, ``DateTimeRangeFilter``
    A range of dates or of dates and times, with the operators "between" and
    "not between".
``EmptyFilter``
    Whether a collection is empty.
``ModelFilter``
    One or several related entities. It renders an ``EntityType`` by default,
    or an autocomplete with ``ModelAutocompleteType``.
``NullFilter``
    Whether a property is ``null``.
``NumberFilter``
    A number, with the operators "=", ">", ">=", "<" and "<=".
``StringFilter``
    Text, with the operators "contains", "does not contain", "is equal to",
    "is not equal to", "starts with" and "ends with".
``StringListFilter``
    Values in a serialized array of strings.
``UidFilter``
    A UUID or a ULID (requires ``symfony/uid``).

The following sections describe the filters with options of their own.

BooleanFilter
~~~~~~~~~~~~~

``treat_null_as`` (default: ``null``) decides how the filter treats ``null``
in the database. With ``false``, "no" also finds ``null``; with ``true``, "yes"
also finds ``null``; with ``null``, neither does.

StringFilter
~~~~~~~~~~~~

* ``force_case_insensitivity`` (default: ``false``): compares the lowercase
  value with the lowercase column. By default, the collation of the database
  decides.
* ``trim`` (default: ``StringFilter::TRIM_BOTH``): removes whitespace around
  the value before searching. The constants ``StringFilter::TRIM_NONE``,
  ``TRIM_LEFT``, ``TRIM_RIGHT`` and ``TRIM_BOTH`` select the sides.
* ``allow_empty`` (default: ``false``): searches for an empty value with "is
  equal to" and "is not equal to". Otherwise, the filter ignores an empty
  value.
* ``global_search`` (default: ``true``): includes the filter in the global
  search of the admin.

UidFilter
~~~~~~~~~

``global_search`` (default: ``false``) includes the filter in the global
search of the admin. A value that is a valid UUID or ULID is compared as such,
any other value as a string.

ChoiceFilter
~~~~~~~~~~~~

Give the filter the form type of the value and its choices::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;
    use Vivace\AdminORMBundle\Filter\ChoiceFilter;

    final class PostAdmin extends AbstractAdmin
    {
        protected function configureDatagridFilters(DatagridMapper $filter): void
        {
            $filter
                ->add('title')
                ->add('state', ChoiceFilter::class, [
                    'label' => 'State',
                    'field_type' => ChoiceType::class,
                    'field_options' => [
                        'choices' => [
                            'New' => 'new',
                            'Open' => 'open',
                            'Closed' => 'closed',
                        ],
                        'multiple' => true,
                    ],
                ]);
        }
    }

For a property mapped to a PHP enum, use Symfony's ``EnumType``::

    // src/Admin/OrderAdmin.php
    use App\Enum\OrderStatus;
    use Symfony\Component\Form\Extension\Core\Type\EnumType;

    $filter->add('status', ChoiceFilter::class, [
        'field_type' => EnumType::class,
        'field_options' => ['class' => OrderStatus::class, 'multiple' => true],
    ]);

ModelFilter
~~~~~~~~~~~

``ModelFilter`` filters by related entities. By default, it renders Symfony's
``EntityType`` with all entities of the target class. When there are too many
of them for a select box, use the autocomplete of the admin instead. It needs
the ``property`` to search for, and the admin of the target class must have a
filter on that property::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;
    use Vivace\AdminORMBundle\Filter\ModelFilter;

    $filter->add('customer', ModelFilter::class, [
        'field_type' => ModelAutocompleteType::class,
        'field_options' => ['property' => 'name', 'minimum_input_length' => 2],
    ]);

The operator "is not equal to" also finds the records without a related
entity.

DateFilter and DateRangeFilter
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

``DateFilter`` with the operator "=" finds the whole day.
``DateRangeFilter`` renders two dates and finds the records between them,
including the whole end day. If only one of the dates is set, it finds all
records since or until that date::

    // src/Admin/PostAdmin.php
    use Vivace\AdminORMBundle\Filter\DateRangeFilter;

    $filter->add('createdAt', DateRangeFilter::class);

The value fields are ``Vivace\Form\Type\DateRangeType`` and
``Vivace\Form\Type\DateTimeRangeType``; with ``field_type`` you can use a
picker of `Vivace Form Extensions`_ instead, for example
``Vivace\Form\Type\DateRangePickerType``.

The date filters also work with columns that store a Unix timestamp: set the
option ``input_type`` to ``timestamp``::

    // src/Admin/PostAdmin.php
    use Vivace\AdminORMBundle\Filter\DateTimeRangeFilter;

    $filter->add('timestamp', DateTimeRangeFilter::class, ['input_type' => 'timestamp']);

ClassFilter
~~~~~~~~~~~

``ClassFilter`` filters entities of an inheritance hierarchy by their class.
The option ``sub_classes`` lists the classes to choose from, as label and
class name::

    // src/Admin/ContentAdmin.php
    use Vivace\AdminORMBundle\Filter\ClassFilter;

    $filter->add('type', ClassFilter::class, ['sub_classes' => $this->getSubClasses()]);

NullFilter and EmptyFilter
~~~~~~~~~~~~~~~~~~~~~~~~~~

``NullFilter`` and ``EmptyFilter`` offer "yes" and "no". With ``NullFilter``,
"yes" finds the records whose property is ``null``; with ``EmptyFilter``, the
records whose collection is empty. "No" finds the others. The option
``inverse`` swaps the meaning of "yes" and "no". In this example, "Deleted:
yes" finds the posts that have a date of deletion::

    // src/Admin/PostAdmin.php
    use Vivace\AdminORMBundle\Filter\EmptyFilter;
    use Vivace\AdminORMBundle\Filter\NullFilter;

    $filter
        ->add('deleted', NullFilter::class, ['field_name' => 'deletedAt', 'inverse' => true])
        ->add('tags', EmptyFilter::class);

StringListFilter
~~~~~~~~~~~~~~~~

``StringListFilter`` searches a column of the Doctrine type ``array``, which
stores a PHP-serialized array of strings. DBAL 4 no longer has this type, so
the filter is only useful with DBAL 3. Its operators are "contains", "does not
contain" and "is equal to"::

    // src/Admin/PostAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
    use Vivace\AdminORMBundle\Filter\StringListFilter;

    $filter->add('labels', StringListFilter::class, [
        'field_type' => ChoiceType::class,
        'field_options' => [
            'choices' => [
                'patch' => 'patch',
                'minor' => 'minor',
                'major' => 'major',
            ],
            'multiple' => true,
        ],
    ]);

.. note::

    The filter compares serialized text, so it can give wrong results with
    associative arrays, where it cannot tell keys from values. If you need
    complex queries on these values or the table is large, store them in a
    table of their own with a ``OneToMany`` association.

Filtering by Related Entities
-----------------------------

A dot separates the properties of related entities. The bundle joins the
associations of the path::

    // src/Admin/UserAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;

    final class UserAdmin extends AbstractAdmin
    {
        protected function configureDatagridFilters(DatagridMapper $filter): void
        {
            $filter
                ->add('id')
                ->add('firstName')
                ->add('lastName')
                ->add('address.street')
                ->add('address.zipCode')
                ->add('address.town');
        }
    }

Each part of the path except the last must be an association or an embedded
object. Through a collection, a record matches if one of its related entities
matches.

Labels
------

The ``label`` option sets the label of the filter::

    // src/Admin/PostAdmin.php
    $filter->add('tags', null, [
        'label' => 'Keywords',
        'field_options' => ['expanded' => true, 'multiple' => true],
    ]);

Callback Filters
----------------

``CallbackFilter`` applies a callable of your own to the query. The callable
receives the query, the alias of the entity, the name of the field and the
submitted data, and returns whether it changed the query (whether the filter is
active). The option ``field_type`` sets the form type of the value::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use App\Entity\Comment;
    use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;
    use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminBundle\Filter\Model\FilterData;
    use Vivace\AdminORMBundle\Datagrid\ProxyQuery;
    use Vivace\AdminORMBundle\Filter\CallbackFilter;

    final class PostAdmin extends AbstractAdmin
    {
        protected function configureDatagridFilters(DatagridMapper $filter): void
        {
            $filter
                ->add('title')
                ->add('withOpenComments', CallbackFilter::class, [
                    'label' => 'With comments to moderate',
                    // any callable works, for example [$this, 'filterWithOpenComments']
                    'callback' => $this->filterWithOpenComments(...),
                    'field_type' => CheckboxType::class,
                ]);
        }

        private function filterWithOpenComments(ProxyQueryInterface $query, string $alias, string $field, FilterData $data): bool
        {
            if (true !== $data->getValue()) {
                return false;
            }

            \assert($query instanceof ProxyQuery);
            $parameter = 'status_'.$query->getUniqueParameterId();

            $query->getQueryBuilder()
                ->leftJoin(\sprintf('%s.comments', $alias), 'c')
                ->andWhere(\sprintf('c.status = :%s', $parameter))
                ->setParameter($parameter, Comment::STATUS_MODERATE);

            return true;
        }
    }

The admin applies a filter only when its value or its operator was submitted.
Check the value anyway, as the example does: the value can still be empty.
``getUniqueParameterId()`` gives a number that no other filter of the query
uses, so that parameter names don't collide.

Custom Filters
--------------

A filter of your own extends ``Vivace\AdminORMBundle\Filter\Filter`` and
implements three methods:

* ``filter()`` changes the query. Add conditions with ``applyWhere()`` (or
  ``applyHaving()``), so that the filter takes part in the "and" and "or"
  conditions of the list and is marked active;
* ``getDefaultOptions()`` returns the default options;
* ``getFormOptions()`` returns the options of the filter form: ``field_type``,
  ``field_options``, ``operator_type``, ``operator_options`` and ``label``.

The following filter searches a JSON column on MySQL. It uses the functions of
``scienta/doctrine-json-functions``, which you install and register first:

.. code-block:: terminal

    $ composer require scienta/doctrine-json-functions

.. code-block:: yaml

    # config/packages/doctrine.yaml
    doctrine:
        orm:
            dql:
                string_functions:
                    JSON_CONTAINS: Scienta\DoctrineJsonFunctions\Query\AST\Functions\Mysql\JsonContains
                    JSON_ARRAY: Scienta\DoctrineJsonFunctions\Query\AST\Functions\Mysql\JsonArray
                    JSON_LENGTH: Scienta\DoctrineJsonFunctions\Query\AST\Functions\Mysql\JsonLength

::

    // src/Filter/JsonListFilter.php
    namespace App\Filter;

    use Vivace\AdminBundle\Filter\Model\FilterData;
    use Vivace\AdminBundle\Form\Type\Operator\ContainsOperatorType;
    use Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminORMBundle\Filter\Filter;

    final class JsonListFilter extends Filter
    {
        public function filter(ProxyQueryInterface $query, string $alias, string $field, FilterData $data): void
        {
            if (!$data->hasValue()) {
                return;
            }

            $values = $data->getValue();
            if (!\is_array($values)) {
                $values = [$values];
            }

            $operator = $data->isType(ContainsOperatorType::TYPE_NOT_CONTAINS) ? 'NOT ' : '';
            $conditions = $query->getQueryBuilder()->expr()->andX();

            $parameterName = $this->getNewParameterName($query);
            $conditions->add(\sprintf('%sJSON_CONTAINS(%s.%s, JSON_ARRAY(:%s)) = 1', $operator, $alias, $field, $parameterName));
            $query->getQueryBuilder()->setParameter($parameterName, $values);

            if ($data->isType(ContainsOperatorType::TYPE_EQUAL)) {
                $parameterName = $this->getNewParameterName($query);
                $conditions->add(\sprintf('JSON_LENGTH(%s.%s) = :%s', $alias, $field, $parameterName));
                $query->getQueryBuilder()->setParameter($parameterName, \count($values));
            }

            $this->applyWhere($query, $conditions);
        }

        public function getDefaultOptions(): array
        {
            return [];
        }

        public function getFormOptions(): array
        {
            return [
                'field_type' => $this->getFieldType(),
                'field_options' => $this->getFieldOptions(),
                'operator_type' => ContainsOperatorType::class,
                'label' => $this->getLabel(),
            ];
        }
    }

The admin finds filters by their class among the services with the tag
``vivace.admin.filter.type``:

.. code-block:: yaml

    # config/services.yaml
    services:
        App\Filter\JsonListFilter:
            tags: [vivace.admin.filter.type]

Then use the class like any other filter::

    // src/Admin/PostAdmin.php
    use App\Filter\JsonListFilter;

    $filter->add('labels', JsonListFilter::class, [
        'field_type' => ChoiceType::class,
        'field_options' => ['choices' => ['patch' => 'patch', 'minor' => 'minor'], 'multiple' => true],
    ]);

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
.. _`Vivace Form Extensions`: https://github.com/vivace-project/form-extensions
