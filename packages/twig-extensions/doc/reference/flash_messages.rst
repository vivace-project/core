Flash Messages
==============

Symfony keeps flash messages in the session under a type, such as ``success``
or ``error``, and applications and bundles use many different types. The flash
manager of this package groups them into a few types of its own, each with a
CSS class, so that one template shows all of them.

The Types
---------

Without configuration, the flash manager has three types:

``success`` (CSS class ``success``)
    The flash types ``success``, ``vivace_flash_success`` and
    ``sonata_user_success`` (the type of SonataUserBundle, which Vivace does
    not take over).

``warning`` (CSS class ``warning``)
    The flash types ``warning`` and ``vivace_flash_info``.

``danger`` (CSS class ``danger``)
    The flash types ``error``, ``vivace_flash_error`` and
    ``sonata_user_error`` (the type of SonataUserBundle).

VivaceAdminBundle adds its messages with the types ``vivace_flash_success``,
``vivace_flash_info`` and ``vivace_flash_error``; use them in your admin
controllers as well::

    // src/Controller/Admin/InvoiceAdminController.php
    $this->addFlash('vivace_flash_success', 'The invoice is marked as paid.');

Messages of a flash type that belongs to no type of the manager stay in the
session and do not appear.

Adding Types
------------

List more flash types under an existing type, or add a type of your own:

.. code-block:: yaml

    # config/packages/vivace_twig.yaml
    vivace_twig:
        flashmessage:
            success:
                types: [app_saved]
            info:
                css_class: info
                types: [app_notice]

The flash types you list are added to those of the defaults. A type without
``css_class`` uses its name as CSS class. Your types come first when the
messages are shown.

Showing the Messages
--------------------

Include the template of the bundle where the messages belong in your layout:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {% include '@VivaceTwig/FlashMessage/render.html.twig' %}

It shows each message as a Bootstrap alert with the class
``alert-<CSS class>`` and a close button. When a type has more messages than
the variable ``collapse`` (default ``1``), they share one alert: it shows the
first messages, and a "more" link with the number of messages shows the
others. ``collapse: 0`` shows each message in its own alert:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {% include '@VivaceTwig/FlashMessage/render.html.twig' with {collapse: 3} %}

The template uses the markup of Bootstrap 3, like the layout of
VivaceAdminBundle. Outside the admin, the grouped messages need the stylesheet
``bundles/vivacetwig/css/flashmessage.css`` of the bundle. With
`vivace-project/adminlte-theme-bundle`_, the theme replaces the template with
Bootstrap 5 alerts.

.. caution::

    The template shows the messages as HTML, without escaping them. If a
    message contains data that users entered, such as the name of a customer,
    escape it before you add it::

        // src/Controller/Admin/CustomerAdminController.php
        $this->addFlash('vivace_flash_success', \sprintf(
            'Customer "%s" is saved.',
            htmlspecialchars($customer->getName(), \ENT_QUOTES),
        ));

Your Own Template
-----------------

Three Twig functions give you everything the template of the bundle uses:

``vivace_flashmessages_types()``
    Returns the names of the types.

``vivace_flashmessages_get(type)``
    Returns the messages of a type and removes them from the session.

``vivace_flashmessages_class(type, default)``
    Returns the CSS class of a type, or ``default`` for an unknown type.

This template shows the messages as Bootstrap 5 alerts:

.. code-block:: html+twig

    {# templates/_flash_messages.html.twig #}
    {% for type in vivace_flashmessages_types() %}
        {% for message in vivace_flashmessages_get(type) %}
            <div class="alert alert-{{ vivace_flashmessages_class(type, 'secondary') }} alert-dismissible" role="alert">
                {{ message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="{{ 'message_close'|trans({}, 'VivaceTwigBundle') }}"></button>
            </div>
        {% endfor %}
    {% endfor %}

Unlike the template of the bundle, it escapes the messages.

The Flash Manager in PHP
------------------------

The flash manager is the service ``vivace.twig.flashmessage.manager``, which
implements ``Vivace\Twig\FlashMessage\FlashManagerInterface``::

    // src/Service/Notifications.php
    namespace App\Service;

    use Symfony\Component\DependencyInjection\Attribute\Autowire;
    use Vivace\Twig\FlashMessage\FlashManagerInterface;

    final class Notifications
    {
        public function __construct(
            #[Autowire(service: 'vivace.twig.flashmessage.manager')]
            private FlashManagerInterface $flashManager,
        ) {
        }

        public function successMessages(): array
        {
            return $this->flashManager->get('success');
        }
    }

Its methods:

* ``get($type)`` returns the messages of a type and removes them from the
  session, like the Twig function;
* ``getHandledTypes()`` returns the names of the types, ``getTypes()`` the
  types with their flash types;
* ``getRenderedHtmlClassAttribute($type, $default)`` returns the CSS class of a
  type, ``handlesType($type)`` tells whether the type exists;
* ``addFlash($type, $message)`` adds a message to the session.

.. _`vivace-project/adminlte-theme-bundle`: https://github.com/vivace-project/adminlte-theme-bundle
