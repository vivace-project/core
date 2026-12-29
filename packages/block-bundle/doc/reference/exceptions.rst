Exception Strategy
==================

A block should not take a whole page down. When a block service throws an
exception while rendering a block, the bundle logs it and hands it to the
exception strategy, which decides in two steps what happens:

#. a **filter** decides whether to handle the exception or to ignore it. An
   ignored exception leaves the block empty;
#. a **renderer** decides what to do with a handled exception: show a message
   in place of the block, or throw it on to Symfony.

The default strategy uses the filter ``debug_only`` and the renderer
``throw``: in debug mode, you see the exception on Symfony's error page; in
production, the block stays empty and the rest of the page is rendered.

The strategy covers the rendering of a block (the methods ``load()`` and
``execute()`` of its block service). The bundle also logs the following
errors and hands them to the strategy:

* a block that is rendered inside itself, directly or through its children,
  and a block nested more than 50 levels deep: the bundle does not render
  such a block and passes a ``RuntimeException`` instead, so that the
  structure cannot take the PHP process down;
* for a block object, such as a block your application stores, the errors
  while its settings are resolved, for example when the block service of its
  type no longer exists.

For a block given as an array in a template, errors before the rendering,
such as a block type that does not exist or an invalid setting passed in
Twig, are thrown directly: a developer wrote that template and should see
them.

Filters
-------

The bundle has four filters:

* ``debug_only``: handles exceptions in debug mode only (the default);
* ``ignore_block_exception``: handles all exceptions except the ones that
  implement ``Vivace\BlockBundle\Exception\BlockExceptionInterface``;
* ``keep_all``: handles all exceptions;
* ``keep_none``: ignores all exceptions.

.. caution::

    With ``keep_none``, a failing block disappears from the page without a
    trace except the log. Use it with care.

Renderers
---------

The bundle has three renderers:

* ``inline``: renders ``@VivaceBlock/Block/block_exception.html.twig`` in
  place of the block, with the name of the block and, in debug mode only, the
  message of the exception. Outside debug mode, it shows "An error occurred
  while rendering this block." instead, because exception messages often
  contain internal details such as SQL errors or file paths. The template gets
  the variables ``block``, ``exception`` and ``debug`` (whether the
  application runs in debug mode), so a template of your own can decide what
  to show. `VivaceAdminlteThemeBundle`_ replaces this template with an alert
  of AdminLTE 4;
* ``inline_debug``: renders ``@VivaceBlock/Block/block_exception_debug.html.twig``
  in place of the block, with the class, the message and the stack trace of
  the exception, in debug mode only; outside debug mode, the block stays
  empty;
* ``throw``: throws the exception on, so that Symfony handles it (the
  default).

Choosing the Filter and the Renderer
------------------------------------

Set the default for all blocks:

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        exception:
            default:
                filter: keep_all
                renderer: inline

Or set them for a single block type:

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        blocks:
            vivace.block.service.rss:
                exception: { filter: keep_all, renderer: inline }

Filters and Renderers of Your Own
---------------------------------

A filter implements ``Vivace\BlockBundle\Exception\Filter\FilterInterface``
(the method ``handle()`` returns whether to handle the exception), a renderer
``Vivace\BlockBundle\Exception\Renderer\RendererInterface`` (the method
``render()`` returns the response of the block). The strategy fetches them from
the container by their service id, so register them as public services and
name them in the configuration:

.. code-block:: yaml

    # config/services.yaml
    services:
        App\Block\Exception\LoggedInUserFilter:
            public: true

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        exception:
            filters:
                debug_only: vivace.block.exception.filter.debug_only
                ignore_block_exception: vivace.block.exception.filter.ignore_block_exception
                keep_all: vivace.block.exception.filter.keep_all
                keep_none: vivace.block.exception.filter.keep_none
                logged_in_user: App\Block\Exception\LoggedInUserFilter

A list of ``filters`` or ``renderers`` in your configuration replaces the
list of the bundle, so repeat the filters and renderers of the bundle that you
use, the defaults ``debug_only`` and ``throw`` in particular.

.. _`VivaceAdminlteThemeBundle`: https://github.com/vivace-project/adminlte-theme-bundle
