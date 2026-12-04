Rapid Prototyping
=================

At the start of a project, pages are often built as static HTML first, maybe by
someone else, and turned into Twig templates later. The template block lets you
cut such pages into blocks right away and replace each one with a real block
service when its logic is ready, without touching the page again.

Pages Without Controllers
-------------------------

Symfony's ``TemplateController`` renders a template straight from a route, so
you can add the pages of a prototype without writing controllers:

.. code-block:: yaml

    # config/routes.yaml
    privacy:
        path: /privacy
        controller: Symfony\Bundle\FrameworkBundle\Controller\TemplateController
        defaults:
            template: 'static/privacy.html.twig'

See `Rendering a Template Directly from a Route`_ in the Symfony
documentation.

Parts of Pages as Blocks
------------------------

Parts that repeat on several pages, like a menu or a sidebar, can go into
templates of their own. Twig's ``include`` works for markup, and the ``render()``
function of Symfony calls a controller for parts that need data, at the cost of
a sub-request with its events for each part.

The template block (``vivace.block.service.template``) sits in between: it
renders a template like ``include``, but as a block. Start with the static
markup in a template:

.. code-block:: html+twig

    {# templates/block/navigation.html.twig #}
    {% extends vivace_block.templates.block_base %}

    {% block block %}
        <nav>
            <a href="/">Home</a>
            <a href="/privacy">Privacy</a>
        </nav>
    {% endblock %}

and render it with the template block:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'vivace.block.service.template' }, {
        template: 'block/navigation.html.twig',
    }) }}

When the navigation needs real data, write a block service for it (see
:doc:`Your First Block </reference/your_first_block>`), point its
``template`` setting at the same template, and change the type in the call:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'app.block.navigation' }) }}

The blocks also appear in the :doc:`profiler </reference/profiler>` with their
rendering time, which shows early which parts of a page are slow.

Example
-------

The layout of a prototype might look like this:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    <!DOCTYPE html>
    <html>
        <head>
            <link rel="stylesheet" href="{{ asset('css/default.css') }}">
        </head>
        <body>
            <div class="container">
                {{ vivace_block_render({ type: 'vivace.block.service.template' }, {
                    template: 'block/navigation.html.twig',
                }) }}

                <div class="sidebar">
                    {{ vivace_block_render({ type: 'vivace.block.service.template' }, {
                        template: 'block/sidebar.html.twig',
                    }) }}
                </div>

                <main>
                    {% block body %}{% endblock %}
                </main>
            </div>
        </body>
    </html>

.. _`Rendering a Template Directly from a Route`: https://symfony.com/doc/current/templates.html#rendering-a-template-directly-from-a-route
