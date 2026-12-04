Vivace Twig Extensions
======================

Vivace Twig Extensions adds Twig functions, a filter and a tag that
VivaceAdminBundle uses in its templates: flash messages grouped by type, each
type with its CSS class; a filter that turns the status of an object into a CSS
class; and a box that shows the name of a template while you develop. They work
in every Twig template of a Symfony application.

Table of Contents
-----------------

* :doc:`Flash Messages </reference/flash_messages>` (flash types, CSS classes,
  the template, grouped messages, your own template)
* :doc:`Status Helper </reference/status_helper>` (CSS classes from the status
  of an object, renderers)
* :doc:`Template Box </reference/template_box>` (the name of a template in
  debug mode)

Technical Requirements
----------------------

Vivace Twig Extensions requires the following:

* PHP 8.2 or higher;
* Twig 3.13 or higher;
* Symfony 7.4, or Symfony 8.1 or higher, with FrameworkBundle and TwigBundle.

The flash messages also need the session.

Installation
------------

Run the following command to install the package:

.. code-block:: terminal

    $ composer require vivace-project/twig-extensions

Symfony Flex does not register the bundle of this package, so add it to the
``config/bundles.php`` file of your application::

    // config/bundles.php
    return [
        // ...
        Vivace\Twig\Bridge\Symfony\VivaceTwigBundle::class => ['all' => true],
    ];

The functions, the filter and the tag are now available in your templates.
Start with the :doc:`flash messages </reference/flash_messages>`.

Using the Extensions Without the Bundle
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

The extensions are ordinary Twig extensions, so you can also add them to a Twig
environment yourself. The functions and the filter run in Twig runtimes, which
the environment gets from a runtime loader::

    // config/twig.php
    use App\Twig\OrderStatusRenderer;
    use Twig\RuntimeLoader\FactoryRuntimeLoader;
    use Vivace\Twig\Extension\StatusExtension;
    use Vivace\Twig\Extension\StatusRuntime;
    use Vivace\Twig\Extension\TemplateExtension;

    $statusRuntime = new StatusRuntime();
    $statusRuntime->addStatusService(new OrderStatusRenderer());

    $twig->addExtension(new StatusExtension());
    $twig->addExtension(new TemplateExtension(debug: true));
    $twig->addRuntimeLoader(new FactoryRuntimeLoader([
        StatusRuntime::class => static fn (): StatusRuntime => $statusRuntime,
    ]));

The flash messages need Symfony's ``RequestStack`` and session in any case.

Configuration Reference
-----------------------

These are the available options and their defaults:

.. code-block:: yaml

    # config/packages/vivace_twig.yaml
    vivace_twig:
        # the form style of the application, "standard" or "horizontal"
        form_type: standard

        # your flash message types, added to the defaults (see Flash Messages)
        flashmessage:
            # the name of a type, such as success or info
            success:
                # the CSS class of the type; default: the name of the type
                css_class: success
                # the flash types that belong to it
                types: [app_saved]

The ``form_type`` option sets the global Twig variable
``wrap_fields_with_addons``: ``true`` in the standard style, ``false`` in the
horizontal style. The date pickers of `vivace-project/form-extensions`_ read it
and wrap their field in another ``input-group`` element when it is ``true``.

Credits
-------

This documentation is based on the documentation of the Sonata Project's
``sonata-project/twig-extensions``, released under the MIT License.

.. _`vivace-project/form-extensions`: https://github.com/vivace-project/form-extensions
