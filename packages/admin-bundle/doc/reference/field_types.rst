Field Types
===========

In the list and show views, every field has a type. The type selects the
template that renders the value of the field. You pass it as the second
argument of ``add()`` in ``configureListFields()`` and ``configureShowFields()``::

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
                ->addIdentifier('name')
                ->add('price', FieldDescriptionInterface::TYPE_CURRENCY, [
                    'currency' => 'CHF',
                ])
                // no type: it is guessed from the mapping of the property
                ->add('active')
            ;
        }
    }

When you pass ``null``, the persistence bundle guesses the type from the
mapping of the property. With ``vivace-project/admin-orm-bundle``, a Doctrine
``boolean`` column becomes ``TYPE_BOOLEAN``, a ``date`` column ``TYPE_DATE``, a
``text`` column ``TYPE_TEXTAREA``, a column mapped to a PHP enum ``TYPE_ENUM``,
an association one of the association types, and a column without a matching
type ``TYPE_STRING``.

.. note::

    These types are only used to display values. The fields of the create and
    edit forms use Symfony form types, see :doc:`/reference/form_types`.

Available Types
---------------

The types are constants of
``Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface``:

=============================  ===============================================================
Type                           Displays
=============================  ===============================================================
``TYPE_ARRAY``                 the keys and values of an array, including nested arrays
``TYPE_BOOLEAN``               a green "yes" or a red "no" label
``TYPE_CHOICE``                the label of the value in the ``choices`` option
``TYPE_CURRENCY``              the number after the code of the ``currency`` option
``TYPE_DATE``                  a date
``TYPE_DATETIME``              a date and time
``TYPE_EMAIL``                 a ``mailto:`` link
``TYPE_ENUM``                  a case of a PHP enum
``TYPE_FLOAT``                 the number as it is
``TYPE_HTML``                  raw HTML, optionally without tags or truncated
``TYPE_INTEGER``               the number as it is
``TYPE_PERCENT``               the value multiplied by 100, followed by ``%``
``TYPE_STRING``                the value as text
``TYPE_TEXTAREA``              the value as text, like ``TYPE_STRING``
``TYPE_TIME``                  a time
``TYPE_TRANS``                 the translated value
``TYPE_URL``                   a link
``TYPE_MANY_TO_MANY``          the related objects, each linked to its admin
``TYPE_MANY_TO_ONE``           the related object, linked to its admin
``TYPE_ONE_TO_MANY``           the related objects, each linked to its admin
``TYPE_ONE_TO_ONE``            the related object, linked to its admin
=============================  ===============================================================

Every type accepts the ``template`` option to render one field with a
template of your own, see `Creating Your Own Field Type`_.

In the list, the ``editable`` option lets users change a value without
opening the edit form. It works for the types ``TYPE_BOOLEAN``,
``TYPE_CHOICE``, ``TYPE_CURRENCY``, ``TYPE_EMAIL``, ``TYPE_ENUM``,
``TYPE_FLOAT``, ``TYPE_HTML``, ``TYPE_INTEGER``, ``TYPE_PERCENT``,
``TYPE_STRING``, ``TYPE_TEXTAREA`` and ``TYPE_URL``, and requires the edit
permission on the object. ``TYPE_TEXTAREA`` and ``TYPE_HTML`` are edited in a
textarea, choices and enums in a select list. See :doc:`/reference/action_list` for this and the
other options of list fields.

``TYPE_ARRAY``
--------------

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``inline``                     ``true`` displays the array on one line in square brackets,
                               ``false`` as a bulleted list. Defaults to ``true`` in the list
                               and to ``false`` in the show view.
``display``                    What to display: ``both`` (default), ``keys`` or ``values``.
``key_translation_domain``     Translates the keys: ``false`` (default) does not translate
                               them, ``true`` uses the translation domain of the admin,
                               ``null`` the default domain, and a string that domain.
``value_translation_domain``   Translates the values, with the same choices as
                               ``key_translation_domain``.
=============================  ===============================================================

::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
    use Vivace\AdminBundle\Show\ShowMapper;

    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            ->add('options', FieldDescriptionInterface::TYPE_ARRAY, [
                'inline' => true,
                'display' => 'both',
                'key_translation_domain' => true,
                'value_translation_domain' => false,
            ])
        ;
    }

``TYPE_BOOLEAN``
----------------

``true`` is displayed as a green "yes" label, ``false`` as a red "no" label.

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``inverse``                    Swaps the colors: green for ``false``, red for ``true``.
=============================  ===============================================================

::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('discontinued', FieldDescriptionInterface::TYPE_BOOLEAN, [
                'editable' => true,
                'inverse' => true,
            ])
        ;
    }

.. tip::

    Prefer properties that name a positive state (``active`` rather than
    ``inactive``). Use ``inverse`` when no good positive name exists.

``TYPE_CHOICE``
---------------

The value is looked up in the keys of the ``choices`` option, and the
matching label is displayed. A value without a matching key is displayed as
it is.

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``choices``                    The labels, indexed by value.
``choice_translation_domain``  Translates the labels in this domain. Without it, the labels
                               are displayed as they are.
``multiple``                   ``true`` if the value is a list of values. Defaults to
                               ``false``.
``delimiter``                  The separator between the labels of multiple values. Defaults
                               to ``', '``, a comma and a space.
``safe``                       ``true`` outputs the label as raw HTML. Defaults to ``false``.
``required``                   With ``editable``: ``false`` adds an empty choice to the
                               inline editor. Defaults to ``true``.
``class``                      With ``editable`` on an association: the class of the related
                               model, so the submitted identifier is turned into the object.
=============================  ===============================================================

::

    // src/Admin/CustomerAdmin.php
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
    use Vivace\AdminBundle\Show\ShowMapper;

    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            // displays "30 days net" for the value "net30"
            ->add('paymentTerms', FieldDescriptionInterface::TYPE_CHOICE, [
                'choices' => [
                    'prepaid' => 'Prepayment',
                    'net30' => '30 days net',
                ],
                'choice_translation_domain' => 'messages',
            ])
            // displays "red | blue" for the value ['r', 'b']
            ->add('colors', FieldDescriptionInterface::TYPE_CHOICE, [
                'multiple' => true,
                'delimiter' => ' | ',
                'choices' => [
                    'r' => 'red',
                    'g' => 'green',
                    'b' => 'blue',
                ],
            ])
        ;
    }

When the field is ``editable``, the inline editor offers the ``choices``, and
the admin accepts only these values.

``TYPE_DATE``, ``TYPE_DATETIME`` and ``TYPE_TIME``
--------------------------------------------------

The value is formatted with the `date filter`_ of Twig.

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``format``                     The format of the date filter. Defaults to ``F j, Y`` for
                               ``TYPE_DATE``, ``H:i:s`` for ``TYPE_TIME`` and the default
                               format of Twig for ``TYPE_DATETIME``.
``timezone``                   The timezone to display the value in, for example
                               ``Europe/Zurich``. Defaults to the default timezone of Twig.
=============================  ===============================================================

The ``timezone`` option does for the list what the `view_timezone`_ option
does for the date types of a form: you can store a date in UTC and display it
in the timezone of the user::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Datagrid\ListMapper;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('orderDate', null, [
                'format' => 'd.m.Y H:i',
                'timezone' => 'Europe/Zurich',
            ])
        ;
    }

.. tip::

    The date filter of Twig does not translate month names. To display dates
    in the language of the user, replace the templates of these types with
    your own, for example with the ``format_date`` filter of the
    ``twig/intl-extra`` package. `Creating Your Own Field Type`_ shows how.

``TYPE_EMAIL``
--------------

The value is displayed as a ``mailto:`` link.

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``as_string``                  ``true`` displays the address as text, without a link.
``subject``                    The subject the link puts into the new message.
``body``                       The text the link puts into the new message.
=============================  ===============================================================

``TYPE_ENUM``
-------------

Displays a case of a PHP enum. By default the name of the case is displayed.

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``use_value``                  ``true`` displays the value of a backed enum instead of the
                               name of the case. Defaults to ``false``.
``enum_translation_domain``    Translates the displayed name or value in this domain.
=============================  ===============================================================

If the enum implements ``Symfony\Contracts\Translation\TranslatableInterface``,
both options are ignored and the ``trans()`` method of the enum renders the
value. Symfony's ``EnumType`` form type uses the same method for the labels of
its choices, so one method serves the list, the show view and the form::

    // src/Enum/OrderStatus.php
    namespace App\Enum;

    use Symfony\Contracts\Translation\TranslatableInterface;
    use Symfony\Contracts\Translation\TranslatorInterface;

    enum OrderStatus: string implements TranslatableInterface
    {
        case Pending = 'pending';
        case Paid = 'paid';
        case Shipped = 'shipped';

        public function trans(TranslatorInterface $translator, ?string $locale = null): string
        {
            return $translator->trans(ucfirst($this->value), [], 'messages', $locale);
        }
    }

::

    // src/Admin/OrderAdmin.php
    use App\Enum\OrderStatus;
    use Symfony\Component\Form\Extension\Core\Type\EnumType;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            // TYPE_ENUM is guessed from the mapping of the property
            ->add('status')
        ;
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('status', EnumType::class, ['class' => OrderStatus::class])
        ;
    }

To make an enum ``editable`` in the list, pass the ``choices`` (the labels,
indexed by the values of the cases) and the enum class in the ``class``
option, so the submitted value is turned into a case::

    // src/Admin/OrderAdmin.php
    use App\Enum\OrderStatus;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('status', FieldDescriptionInterface::TYPE_ENUM, [
                'editable' => true,
                'class' => OrderStatus::class,
                'choices' => [
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'shipped' => 'Shipped',
                ],
                'choice_translation_domain' => 'messages',
            ])
        ;
    }

``TYPE_CURRENCY`` and ``TYPE_PERCENT``
--------------------------------------

``TYPE_CURRENCY`` displays the code of the ``currency`` option followed by
the number, for example ``CHF 12.5``. Use an `ISO 4217`_ code such as ``EUR``
or ``CHF``.

``TYPE_PERCENT`` multiplies the value by 100 and adds a percent sign: ``0.155``
becomes ``15.5 %``.

Neither type formats the number for a language. To show amounts with
thousands separators and a fixed number of decimals, use templates of your
own, as described in `Creating Your Own Field Type`_.

``TYPE_TRANS``
--------------

Translates the value.

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``value_translation_domain``   The translation domain. Defaults to the translation domain of
                               the admin.
``format``                     A ``sprintf()`` format applied to the value before it is
                               translated, for example ``order.status.%s``.
``safe``                       ``true`` outputs the translation as raw HTML.
=============================  ===============================================================

::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            // translates "order.status.paid" for the value "paid"
            ->add('state', FieldDescriptionInterface::TYPE_TRANS, [
                'format' => 'order.status.%s',
                'value_translation_domain' => 'messages',
            ])
        ;
    }

``TYPE_URL``
------------

Displays a link to an external website or to a route of your application.

=====================================  ========================================================
Option                                 Description
=====================================  ========================================================
``url``                                The link target, for example
                                       ``https://example.com``.
``route.name``                         The name of the route to link to.
``route.parameters``                   The parameters of the route.
``route.absolute``                     ``true`` generates an absolute URL. Defaults to
                                       ``false``.
``route.identifier_parameter_name``    Adds the identifier of the object to the route
                                       parameters under this name.
``hide_protocol``                      ``true`` removes ``http://`` and ``https://`` from
                                       the link text.
``attributes``                         HTML attributes of the link, for example
                                       ``['target' => '_blank']``.
``safe``                               ``true`` outputs the link text as raw HTML.
``allowed_schemes``                    The schemes a value may use to be rendered as a link
                                       when neither ``url`` nor ``route`` is set. Defaults to
                                       ``['http', 'https', 'ftp', 'mailto', 'tel']``.
=====================================  ========================================================

::

    // src/Admin/SupplierAdmin.php
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            // value "https://example.com":
            // <a href="https://example.com">https://example.com</a>
            ->add('website', FieldDescriptionInterface::TYPE_URL)

            // value "https://example.com":
            // <a href="https://example.com" target="_blank">example.com</a>
            ->add('website', FieldDescriptionInterface::TYPE_URL, [
                'attributes' => ['target' => '_blank'],
                'hide_protocol' => true,
            ])

            // value "Price list":
            // <a href="https://example.com/prices">Price list</a>
            ->add('priceListTitle', FieldDescriptionInterface::TYPE_URL, [
                'url' => 'https://example.com/prices',
            ])

            // value "Price list", object with the identifier 123:
            // <a href="https://shop.example.com/supplier/123/prices.pdf">Price list</a>
            ->add('priceListTitle', FieldDescriptionInterface::TYPE_URL, [
                'route' => [
                    'name' => 'app_supplier_price_list',
                    'absolute' => true,
                    'parameters' => ['_format' => 'pdf'],
                    'identifier_parameter_name' => 'id',
                ],
            ])
        ;
    }

When the value itself is the link target, it is only rendered as a link if
it is a relative URL or uses one of the ``allowed_schemes``. Other values, for
example ``javascript:alert(1)``, are displayed as text, because they would run
in the admin when clicked.

.. caution::

    Do not use ``TYPE_URL`` with ``addIdentifier()``: the identifier already
    links to the object, and the result would be a link inside a link.

``TYPE_HTML``
-------------

Displays the value as raw HTML, or as text without tags.

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``strip``                      ``true`` removes the HTML tags.
``truncate``                   Removes the HTML tags and shortens the text. ``true`` uses the
                               defaults of the three options below.
``truncate.length``            The length of the text, including the ellipsis. Defaults to
                               ``30``.
``truncate.cut``               ``false`` keeps the last word whole, so the text may get
                               longer than ``length``. Defaults to ``true``.
``truncate.ellipsis``          The text appended to the shortened text. Defaults to ``...``.
=============================  ===============================================================

The value is output without escaping, so only use this type for HTML that
you trust. ``truncate`` counts HTML entities such as ``&amp;`` as several
characters; configure your HTML editor not to write entities if you
truncate its output.

::

    // src/Admin/ArticleAdmin.php
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

    protected function configureListFields(ListMapper $list): void
    {
        // the value of "content" is:
        // <p><strong>Creating a Template for the Field</strong> and form</p>
        $list
            // <p><strong>Creating a Template for the Field</strong> and form</p>
            ->add('content', FieldDescriptionInterface::TYPE_HTML)

            // Creating a Template for the Field and form
            ->add('content', FieldDescriptionInterface::TYPE_HTML, [
                'strip' => true,
            ])

            // Creating a Template for the...
            ->add('content', FieldDescriptionInterface::TYPE_HTML, [
                'truncate' => true,
            ])

            // Creatin...
            ->add('content', FieldDescriptionInterface::TYPE_HTML, [
                'truncate' => ['length' => 10],
            ])

            // Creating a Template for the Field...
            ->add('content', FieldDescriptionInterface::TYPE_HTML, [
                'truncate' => ['cut' => false],
            ])

            // Creating a Template for, etc.
            ->add('content', FieldDescriptionInterface::TYPE_HTML, [
                'truncate' => ['ellipsis' => ', etc.'],
            ])
        ;
    }

Association Types
-----------------

``TYPE_MANY_TO_ONE`` and ``TYPE_ONE_TO_ONE`` display the related object,
``TYPE_MANY_TO_MANY`` and ``TYPE_ONE_TO_MANY`` the related objects, separated
by commas in the list and as a bulleted list in the show view. If an admin
manages the related model, each object links to its page in that admin, as
far as the user has access to it.

=============================  ===============================================================
Option                         Description
=============================  ===============================================================
``associated_property``        The property displayed for each object, as a property path or
                               a callable that receives the object. Without it, the object
                               needs a ``__toString()`` method.
``route.name``                 The route of the related admin to link to. Defaults to the
                               ``default_admin_route`` option of the configuration
                               (``show``).
``route.parameters``           Additional parameters of the route.
=============================  ===============================================================

::

    // src/Admin/ProductAdmin.php
    use App\Entity\Product;
    use Vivace\AdminBundle\Datagrid\ListMapper;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('category', null, [
                'associated_property' => 'name',
                'route' => ['name' => 'edit'],
            ])
            ->add('accessories', null, [
                'associated_property' => static fn (Product $product): string => $product->getSku(),
            ])
        ;
    }

Creating Your Own Field Type
----------------------------

A field type is a Twig template. To use a template for a single field, pass
it in the ``template`` option::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Datagrid\ListMapper;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('stock', null, [
                'template' => 'admin/product/list_stock.html.twig',
            ])
        ;
    }

To register a type for all admins, or to replace the template of an existing
type, add it to the configuration of the persistence bundle. With
``vivace-project/admin-orm-bundle``, the templates are configured per view
under ``vivace_admin_orm.templates.types``:

.. code-block:: yaml

    # config/packages/vivace_admin_orm.yaml
    vivace_admin_orm:
        templates:
            types:
                list:
                    date: admin/field/list_date.html.twig
                show:
                    date: admin/field/show_date.html.twig
                    dump: admin/field/show_dump.html.twig

A show template extends ``@VivaceAdmin/CRUD/base_show_field.html.twig``,
which renders the row with the label. Override its ``field`` block to render
the value:

.. code-block:: html+twig

    {# templates/admin/field/show_dump.html.twig #}
    {% extends '@VivaceAdmin/CRUD/base_show_field.html.twig' %}

    {% block field %}
        {{ dump(value) }}
    {% endblock %}

A list template extends the template of the list cell. Get it with the
``get_admin_template()`` function, so the template an admin configures for
``base_list_field`` is used:

.. code-block:: html+twig

    {# templates/admin/field/list_date.html.twig #}
    {% extends get_admin_template('base_list_field', admin.code) %}

    {% block field %}
        {%- if value is not empty -%}
            <time datetime="{{ value|date('Y-m-d') }}">{{ value|format_date('medium') }}</time>
        {%- endif -%}
    {% endblock %}

Both templates receive the object in ``object``, the value of the field in
``value``, its options through ``field_description`` and the admin in
``admin``. Use the new type like a built-in one::

    // src/Admin/ProductAdmin.php
    use Vivace\AdminBundle\Show\ShowMapper;

    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            ->add('dimensions', 'dump')
        ;
    }

The templates of the built-in types are in the ``CRUD/`` directory of the
bundle's templates (``@VivaceAdmin/CRUD/list_*.html.twig`` and
``@VivaceAdmin/CRUD/show_*.html.twig``) and are a good starting point.

.. _`date filter`: https://twig.symfony.com/doc/3.x/filters/date.html
.. _`view_timezone`: https://symfony.com/doc/current/reference/forms/types/datetime.html#view-timezone
.. _`ISO 4217`: https://en.wikipedia.org/wiki/ISO_4217
