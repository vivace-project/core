Twig Helpers
============

VivaceBlockBundle adds these Twig functions.

vivace_block_render()
---------------------

``vivace_block_render()`` renders a block and returns its HTML. Its first
argument is the block: either an array with its type, or a block object, such
as a block your application stores in the database. The second argument holds
settings, which win over the settings of the block.

Render a block by its type and settings:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'vivace.block.service.rss' }, {
        title: 'News',
        url: 'https://example.com/news.rss',
    }) }}

The array can also hold the settings, under the key ``settings``. The admin
uses this form for the blocks of its dashboard:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'vivace.block.service.text', settings: { content: '<p>Hello</p>' } }) }}

The type of a block service registered with its class name contains
backslashes, which a Twig string needs twice:

.. code-block:: html+twig

    {# templates/blog/index.html.twig #}
    {{ vivace_block_render({ type: 'App\\Block\\LatestPostsBlockService' }, { limit: 3 }) }}

Render a block object:

.. code-block:: html+twig

    {# templates/page.html.twig #}
    {{ vivace_block_render(block) }}

A type that no block service has is an error, and so is a setting in the
arguments that the block service does not define. For a block given as an
array, the error is thrown; for a block object, the bundle logs it and hands
it to the :doc:`exception strategy </reference/exceptions>`, so that a broken
stored block does not take the whole page down. A block object whose stored
settings don't fit its block service is still rendered: the bundle logs an
error and uses the defaults instead of the stored settings (it keeps a stored
``template``).

vivace_block_render_event()
---------------------------

``vivace_block_render_event()`` dispatches an event, renders the blocks that
the listeners of the event add, and returns their HTML; an empty string if they
add none. Its second argument passes data to the listeners:

.. code-block:: html+twig

    {# templates/blog/post.html.twig #}
    {{ vivace_block_render_event('blog.comments', { target: post }) }}

:doc:`Events </reference/events>` describes how to listen to these events.

vivace_block_exists()
---------------------

``vivace_block_exists()`` tells whether a block type exists:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {% if vivace_block_exists('app.block.latest_posts') %}
        {{ vivace_block_render({ type: 'app.block.latest_posts' }) }}
    {% endif %}

vivace_block_include_javascripts() and vivace_block_include_stylesheets()
-------------------------------------------------------------------------

These two functions remain for templates that call them, but they always
return an empty string: block services have no way to declare assets of their
own. Add the scripts and stylesheets a block needs to your layout, or load them
in the template of the block.
