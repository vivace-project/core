Form Types
==========

The bundle registers the following form types as services. Use them by their
class name, like any Symfony form type; all of them are in the
``Vivace\Form\Type`` namespace.

Date and Date Time Pickers
--------------------------

``DatePickerType`` and ``DateTimePickerType`` show a date picker next to a text
field. They extend Symfony's ``DateType`` and ``DateTimeType``, so all options
of those types apply, such as ``input`` or ``model_timezone``::

    // src/Admin/OrderAdmin.php
    use Vivace\Form\Type\DatePickerType;
    use Vivace\Form\Type\DateTimePickerType;

    final class OrderAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('orderDate', DateTimePickerType::class, ['input' => 'datetime_immutable'])
                ->add('deliveryDate', DatePickerType::class, [
                    'input' => 'datetime_immutable',
                    'required' => false,
                ]);
        }
    }

The same works in a form type of your own::

    // src/Form/DeliveryType.php
    use Vivace\Form\Type\DatePickerType;

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('deliveryDate', DatePickerType::class, [
            'input' => 'datetime_immutable',
            'datepicker_options' => [
                'restrictions' => [
                    'minDate' => new \DateTimeImmutable('today'),
                    'daysOfWeekDisabled' => [0, 6],
                ],
            ],
        ]);
    }

Date Formats and Languages
~~~~~~~~~~~~~~~~~~~~~~~~~~

The types render a single text field (options ``widget: 'single_text'`` and
``html5: false``). By default, ``DatePickerType`` uses the medium date format
of the current locale: ``dd.MM.y`` in ``de_CH``, ``MMM d, y`` in ``en``.
``DateTimePickerType`` adds the time with seconds (``dd.MM.y, HH:mm:ss``), or
without seconds when the picker hides them::

    // src/Admin/OrderAdmin.php
    $form->add('orderDate', DateTimePickerType::class, [
        'datepicker_options' => ['display' => ['components' => ['seconds' => false]]],
    ]);

To use your own format, pass it as an ICU pattern in the ``format`` option,
for example ``'yyyy-MM-dd HH:mm'``. The picker gets the same format, converted
for JavaScript.

The texts of the picker follow the current locale as well. It has translations
for Arabic, Catalan, Dutch, Finnish, French, German, Italian, Polish, Romanian,
Russian, Slovenian, Spanish and Turkish and shows English texts in other
languages.

Picker Options
~~~~~~~~~~~~~~

The ``datepicker_options`` option passes options to the picker. It accepts the
following keys; any other key throws an exception:

* ``allowInputToggle``, ``dateRange``, ``debug``, ``defaultDate``,
  ``keepInvalid``, ``multipleDates``, ``multipleDatesSeparator``,
  ``promptTimeOnDateChange``, ``promptTimeOnDateChangeTransitionDelay``,
  ``stepping``, ``useCurrent``, ``viewDate``;
* ``restrictions``: ``minDate``, ``maxDate``, ``disabledDates``,
  ``enabledDates``, ``daysOfWeekDisabled`` (``0`` for Sunday to ``6``),
  ``disabledHours`` and ``enabledHours`` (``0`` to ``23``);
* ``localization``: ``locale``, ``hourCycle``;
* ``display``: ``sideBySide``, ``calendarWeeks``, ``viewMode`` (``clock``,
  ``calendar``, ``months``, ``years`` or ``decades``), ``toolbarPlacement``
  (``top`` or ``bottom``), ``keepOpen``, ``inline``, ``theme`` (``light``,
  ``dark`` or ``auto``; default ``light``), and the groups ``icons`` (``time``,
  ``date``, ``up``, ``down``, ``previous``, ``next``, ``today``, ``clear``,
  ``close``), ``buttons`` (``today``, ``clear``, ``close``) and
  ``components`` (``calendar``, ``date``, ``month``, ``year``, ``decades``,
  ``clock``, ``hours``, ``minutes``, ``seconds``).

The `options of Tempus Dominus`_ explain what they do. Dates (``defaultDate``,
``viewDate``, ``minDate``, ``maxDate``, ``disabledDates``, ``enabledDates``)
can be ``\DateTimeInterface`` objects or strings::

    // src/Admin/OrderAdmin.php
    $form->add('shippedAt', DateTimePickerType::class, [
        'required' => false,
        'datepicker_options' => [
            'useCurrent' => false,
            'stepping' => 15,
            'display' => [
                'sideBySide' => true,
                'calendarWeeks' => true,
                'components' => ['seconds' => false],
            ],
        ],
    ]);

The Button
~~~~~~~~~~

By default, a calendar icon next to the field opens the picker (a clock icon
with ``viewMode: 'clock'``). With ``'datepicker_use_button' => false``, the
field has no button and a click on the field opens the picker.

The JavaScript
~~~~~~~~~~~~~~

The picker is `Tempus Dominus`_ 6 by Eonasdan, connected to the field by a
`Stimulus`_ controller named ``datepicker``. The bundle ships both, built, as
``bundles/vivaceform/app.js``, together with the stylesheet
``bundles/vivaceform/app.css``. VivaceAdminBundle loads both files on its pages,
and so does `vivace-project/adminlte-theme-bundle`_, whose template renders the
field as a Bootstrap 5 input group. The icons are those of Font Awesome 5 and
later, which the admin loads as well.

The controller dispatches events on the element around the field, so your own
scripts can change the picker:

* ``datepicker:pre-connect`` before it creates the picker, with the options and
  the locale in ``event.detail``;
* ``datepicker:connect`` after it created the picker, with the
  ``TempusDominus`` instance in ``event.detail.datePicker``;
* ``datepicker:post-connect-changed-locale`` after it loaded the translations.

.. _date-pickers-outside-the-admin:

Date Pickers Outside the Admin
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

In an application without VivaceAdminBundle, the date pickers need three more
things.

First, the form theme of the pickers uses the Twig variable
``wrap_fields_with_addons`` of `vivace-project/twig-extensions`_. Install that
package and register its bundle ``Vivace\Twig\Bridge\Symfony\VivaceTwigBundle``
as well.

Second, the page needs the stylesheet and the script of the bundle. The script
registers the controller on the Stimulus application in
``window.vivaceApplication``, so make your application available under that
name. With the Symfony StimulusBundle:

.. code-block:: javascript

    // assets/bootstrap.js
    import { startStimulusApp } from '@symfony/stimulus-bundle';

    const app = startStimulusApp();

    // the date pickers of vivace-project/form-extensions register on this application
    window.vivaceApplication = app;

Then load the script with ``defer`` after your own scripts, so that it runs
once the application exists:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {% block stylesheets %}
        <link rel="stylesheet" href="{{ asset('bundles/vivaceform/app.css') }}">
    {% endblock %}

    {% block javascripts %}
        {% block importmap %}{{ importmap('app') }}{% endblock %}
        <script src="{{ asset('bundles/vivaceform/app.js') }}" defer></script>
    {% endblock %}

Third, load Font Awesome for the icons, or set your own icon classes in
``display.icons``.

Date Ranges
-----------

``DateRangeType`` and ``DateTimeRangeType`` combine two fields, ``start`` and
``end``, labeled "From" and "To". ``DateRangePickerType`` and
``DateTimeRangePickerType`` do the same with date pickers and link them: a date
chosen in the first picker is the earliest date of the second, and a date chosen
in the second is the latest date of the first::

    // src/Form/ReportFilterType.php
    use Vivace\Form\Type\DateRangePickerType;

    $builder->add('period', DateRangePickerType::class, [
        'field_options' => ['input' => 'datetime_immutable'],
    ]);

The data of the field is an array with the keys ``start`` and ``end``. The
options:

``field_type``
    The type of both fields: ``DateType``, ``DateTimeType``,
    ``DatePickerType`` or ``DateTimePickerType``, depending on the range type.

``field_options``
    Options for both fields.

``field_options_start``, ``field_options_end``
    Options for one of the fields; they take precedence over
    ``field_options``. The picker range types set ``field_options_end`` to
    ``['datepicker_options' => ['useCurrent' => false]]`` by default, so that
    the second picker does not fill in the current date when it opens; repeat
    this when you pass your own ``field_options_end``.

The date range filters of VivaceAdminORMBundle use ``DateRangeType`` and
``DateTimeRangeType``. To give a filter date pickers, set its ``field_type``::

    // src/Admin/InvoiceAdmin.php
    use Vivace\AdminORMBundle\Filter\DateRangeFilter;
    use Vivace\Form\Type\DateRangePickerType;

    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter->add('issuedAt', DateRangeFilter::class, [
            'field_type' => DateRangePickerType::class,
        ]);
    }

BooleanType
-----------

``BooleanType`` is a choice of "yes" and "no". Its values are the integers
``BooleanType::TYPE_YES`` (``1``) and ``BooleanType::TYPE_NO`` (``2``). To map
it to a ``bool`` property, set the option ``transform`` to ``true``::

    // src/Form/CustomerType.php
    use Vivace\Form\Type\BooleanType;

    $builder->add('newsletter', BooleanType::class, ['transform' => true]);

The labels are translated in the domain ``VivaceFormBundle``. In the admin, the
type is a good ``field_type`` for a callback filter that asks a yes or no
question.

ImmutableArrayType
------------------

``ImmutableArrayType`` edits an array property with a fixed set of keys, one
field per key. Let's say a ``Page`` has an ``options`` array with a time to
live and a redirect URL::

    // src/Entity/Page.php
    class Page
    {
        private array $options = [
            'ttl' => 1,
            'redirect' => '',
        ];

        public function getOptions(): array
        {
            return $this->options;
        }

        public function setOptions(array $options): void
        {
            $this->options = $options;
        }
    }

The ``keys`` option defines a field for each key, as an array of the key, the
form type and the options of the field::

    // src/Admin/PageAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\IntegerType;
    use Symfony\Component\Form\Extension\Core\Type\UrlType;
    use Vivace\Form\Type\ImmutableArrayType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form->add('options', ImmutableArrayType::class, [
            'keys' => [
                ['ttl', IntegerType::class, ['required' => false]],
                ['redirect', UrlType::class, ['required' => true]],
            ],
        ]);
    }

Instead of the options, the third element can be a closure that returns them
(or ``null``); it receives the form builder, the key and the type. An entry of
``keys`` can also be a ``FormBuilderInterface`` instance of its own.

CollectionType
--------------

``CollectionType`` is the form type that VivaceAdminBundle uses for one-to-many
associations: a list of rows of the same type, to which the user adds rows and
from which they delete rows. The admin renders it; this package provides the
form type and its options. In an admin, the third argument of ``add()`` sets
how the rows are edited::

    // src/Admin/OrderAdmin.php
    use Vivace\Form\Type\CollectionType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form->add('items', CollectionType::class, [
            'by_reference' => false,
            'type_options' => ['delete' => false],
        ], [
            'edit' => 'inline',
            'inline' => 'table',
            'sortable' => 'position',
        ]);
    }

The options of the form type:

``type``
    The form type of the rows (default ``TextType``). The admin sets it to its
    ``AdminType``.

``type_options``
    Options passed to the form of each row.

``modifiable``
    Whether rows can be added and deleted on submit (default ``false``; the
    admin sets it to ``true``). A submitted row with a ``_delete`` value is
    removed.

``pre_bind_data_callback``
    A closure called for each row that is added on submit, with the submitted
    values; it returns the data for the new row. Only used when ``modifiable``
    is ``true``.

``btn_add``
    The label of the button that adds a row (default ``link_add``, "Add new");
    ``false`` hides the button.

``btn_translation_domain``
    The translation domain of the label (default ``VivaceFormBundle``);
    ``false`` shows the label without translation.

The options of the admin field (``edit``, ``inline``, ``sortable`` and others)
are described in the documentation of `vivace-project/admin-orm-bundle`_.

BaseStatusType
--------------

``BaseStatusType`` is an abstract choice type for the statuses of a model,
which a static method of the model class returns. Extend it with the class, the
method and a block prefix for the form theme::

    // src/Form/Type/DeliveryStatusType.php
    namespace App\Form\Type;

    use App\Entity\Delivery;
    use Vivace\Form\Type\BaseStatusType;

    final class DeliveryStatusType extends BaseStatusType
    {
        public function __construct()
        {
            parent::__construct(Delivery::class, 'getStatusList', 'delivery_status');
        }
    }

The method returns the choices as Symfony's ``ChoiceType`` expects them, with
the labels as keys::

    // src/Entity/Delivery.php
    public static function getStatusList(): array
    {
        return [
            'status_open' => self::STATUS_OPEN,
            'status_shipped' => self::STATUS_SHIPPED,
            'status_cancelled' => self::STATUS_CANCELLED,
        ];
    }

Now the type can be used like any other::

    // src/Admin/DeliveryAdmin.php
    use App\Form\Type\DeliveryStatusType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form->add('status', DeliveryStatusType::class);
    }

.. tip::

    For statuses that are a PHP enum, Symfony's ``EnumType`` needs no class of
    its own.

.. _`options of Tempus Dominus`: https://getdatepicker.com/6/options/
.. _`Tempus Dominus`: https://getdatepicker.com/
.. _`Stimulus`: https://stimulus.hotwired.dev/
.. _`vivace-project/twig-extensions`: https://github.com/vivace-project/twig-extensions
.. _`vivace-project/adminlte-theme-bundle`: https://github.com/vivace-project/adminlte-theme-bundle
.. _`vivace-project/admin-orm-bundle`: https://github.com/vivace-project/admin-orm-bundle
