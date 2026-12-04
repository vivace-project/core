Vivace Form Extensions
======================

Vivace Form Extensions adds form types and a validation helper to the Symfony
Form and Validator components: date and date time pickers, date ranges, a
yes/no choice, editable arrays and collections, and a constraint that hands the
validation of an object to a method of a service. VivaceAdminBundle uses them
in its forms and filters, and they work in any Symfony form.

Table of Contents
-----------------

* :doc:`Form Types </reference/form_types>` (date and date time pickers, date
  ranges, yes/no choice, immutable arrays, collections, status choices)
* :doc:`Inline Validation </reference/conditional_validation>` (validation in a
  service, conditional rules, the error element)
* :doc:`Testing </reference/testing>` (unit tests for the rendering of form
  widgets)

Technical Requirements
----------------------

Vivace Form Extensions requires the following:

* PHP 8.2 or higher;
* Symfony 7.4, or Symfony 8.1 or higher;
* Twig 3.

The date pickers format dates in the language of the user with PHP's ``intl``
extension; without it, only English formats are available. Outside
VivaceAdminBundle, they also need `vivace-project/twig-extensions`_ (see
:ref:`Date Pickers Outside the Admin <date-pickers-outside-the-admin>`).

Installation
------------

Run the following command to install the package:

.. code-block:: terminal

    $ composer require vivace-project/form-extensions

Symfony Flex does not register the bundle of this package, so add it to the
``config/bundles.php`` file of your application::

    // config/bundles.php
    return [
        // ...
        Vivace\Form\Bridge\Symfony\VivaceFormBundle::class => ['all' => true],
    ];

The bundle registers the form types and the validator as services and adds its
form theme for the date pickers to Twig. The scripts and styles of the date
pickers are in ``public/bundles/vivaceform/`` once the ``assets:install``
command has run; the ``composer.json`` of a Symfony application runs it after
every ``composer install`` and ``composer update``.

Now you can use the :doc:`form types </reference/form_types>` in your forms.

Using the Form Types Without the Bundle
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

With the Form component on its own, add the date picker types to the form
factory, because they need a format converter and the locale. The other form
types work by their class name::

    // config/forms.php
    use Symfony\Component\Form\Forms;
    use Vivace\Form\Date\JavaScriptFormatConverter;
    use Vivace\Form\Type\DatePickerType;
    use Vivace\Form\Type\DateTimePickerType;

    $converter = new JavaScriptFormatConverter();

    $formFactory = Forms::createFormFactoryBuilder()
        ->addType(new DatePickerType($converter, 'de_CH'))
        ->addType(new DateTimePickerType($converter, 'de_CH'))
        ->getFormFactory();

To render the date pickers, add the form theme
``src/Bridge/Symfony/Resources/views/Form/datepicker.html.twig`` of the package
to your Twig form renderer and define the global Twig variable
``wrap_fields_with_addons``: ``true`` wraps each picker in another
``input-group`` element, ``false`` does not. The inline validation needs the
bundle.

Configuration
-------------

The bundle has one option, the form style of the application:

.. code-block:: yaml

    # config/packages/vivace_form.yaml
    vivace_form:
        # "standard" (the default) or "horizontal"
        form_type: standard

The bundle stores the value in the container parameter
``vivace.form.form_type``. With VivaceAdminBundle, it takes the value of the
admin option ``vivace_admin.options.form_type`` when that option is set. The
templates of this package do not read the parameter: the markup of the date
pickers follows the ``form_type`` option of `vivace-project/twig-extensions`_.

Credits
-------

This documentation is based on the documentation of the Sonata Project's
``sonata-project/form-extensions``, released under the MIT License.

.. _`vivace-project/twig-extensions`: https://github.com/vivace-project/twig-extensions
