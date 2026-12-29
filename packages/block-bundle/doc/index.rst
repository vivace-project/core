VivaceBlockBundle
=================

VivaceBlockBundle renders blocks: small, self-contained parts of a page, such
as a box with the latest posts, a menu or a feed. A block is rendered by a
block service, which takes settings, runs its logic like a small controller and
returns HTML. You render a block in any Twig template with
``vivace_block_render()``, and other code can add blocks to a place of a page
through events.

The Vivace admin is built on it: the boxes of its dashboard are blocks, and its
pages offer places where your own blocks appear. But the bundle has no
dependency on the admin and works in any Symfony application.

Table of Contents
-----------------

* :doc:`Configuration </reference/configuration>` (block settings, contexts,
  templates, full configuration reference)
* :doc:`Twig Helpers </reference/twig_helpers>` (rendering blocks and events in
  templates)
* :doc:`Provided Blocks </reference/provided_blocks>` (text, template, RSS,
  menu, container and empty block)
* :doc:`Your First Block </reference/your_first_block>` (a block service of
  your own, its settings and template, editable blocks)
* :doc:`Profiler </reference/profiler>` (the blocks of a page in the Symfony
  profiler)
* :doc:`Exception Strategy </reference/exceptions>` (what happens when a block
  fails, filters and renderers)
* :doc:`Advanced Usage </reference/advanced_usage>` (how a block is rendered,
  loaders, settings, disabled blocks)
* :doc:`Events </reference/events>` (places on a page that other code fills
  with blocks)
* :doc:`Testing </reference/testing>` (unit tests for block services)
* :doc:`Rapid Prototyping </cookbook/rapid_prototyping>` (static templates as
  blocks)

Technical Requirements
----------------------

VivaceBlockBundle requires the following:

* PHP 8.2 or higher;
* Symfony 7.4, or Symfony 8.1 or higher;
* Twig 3.27 or higher.

Composer installs `Vivace Form Extensions`_ with it, for the forms of editable
blocks. The menu block needs `KnpMenuBundle`_ 3.x (``knplabs/knp-menu-bundle``);
without it, the bundle registers no menu block. The RSS block limits its
downloads completely only with the PHP extension ``curl``, see
:doc:`Provided Blocks </reference/provided_blocks>`.

Installation
------------

Run the following command to install the bundle in your application:

.. code-block:: terminal

    $ composer require vivace-project/block-bundle

If you use `Symfony Flex`_ in your application, the bundle is registered for
you, and it works without configuration. Otherwise, keep reading.

Manual Configuration for Applications Not Using Symfony Flex
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

Register the bundle in the ``config/bundles.php`` file of your application::

    // config/bundles.php
    return [
        // ...
        Vivace\BlockBundle\VivaceBlockBundle::class => ['all' => true],
    ];

For the menu block, register KnpMenuBundle as well::

    // config/bundles.php
    return [
        // ...
        Knp\Bundle\MenuBundle\KnpMenuBundle::class => ['all' => true],
        Vivace\BlockBundle\VivaceBlockBundle::class => ['all' => true],
    ];

Next Steps
----------

Render one of the :doc:`provided blocks </reference/provided_blocks>` in a
template:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'vivace.block.service.text' }, {
        content: '<p>Welcome!</p>',
    }) }}

Then write :doc:`your first block </reference/your_first_block>` and list the
blocks of your application with the console:

.. code-block:: terminal

    $ php bin/console debug:vivace:block

The command lists every block service with its default settings. With the
option ``--context`` (``-c``), it lists only the blocks of a
:ref:`context <block-contexts>`.

Credits
-------

This documentation is based on the documentation of the Sonata Project's
``sonata-project/block-bundle``, released under the MIT License.

.. _`Vivace Form Extensions`: https://github.com/vivace-project/form-extensions
.. _`KnpMenuBundle`: https://github.com/KnpLabs/KnpMenuBundle
.. _`Symfony Flex`: https://symfony.com/doc/current/setup/flex.html
