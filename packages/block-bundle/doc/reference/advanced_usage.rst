Advanced Usage
==============

How a Block Is Rendered
-----------------------

When a template calls ``vivace_block_render()``, the bundle:

#. creates a block context with the context manager (the service
   ``vivace.block.context_manager``). It loads the block (a block object is
   used as it is, anything else goes to the :ref:`block loaders <block-loaders>`)
   and resolves its settings;
#. hands the context to the block renderer, which fetches the block service of
   the block's type, calls its ``load()`` method with the block, then its
   ``execute()`` method with the context;
#. returns the content of the ``Response`` that ``execute()`` returned. If the
   block service throws an exception, the
   :doc:`exception strategy </reference/exceptions>` decides what happens. It
   also handles the errors of the first step for a block object, and a block
   that is rendered inside itself.

``execute()`` works like a small controller: it can use any service it gets
injected, and it renders a template. ``load()`` runs before it; override it in
a block service to prepare the block, for example to load data the block
refers to. ``BlockServiceInterface`` also has ``getCacheKeys()``, which
``AbstractBlockService`` implements; the bundle itself does not call it.

.. _block-settings:

How Settings Are Resolved
-------------------------

The settings of a block come from several places. In ascending order of
precedence:

#. the settings every block has: ``attr`` (an empty array) and ``template``;
#. the defaults of the block service (``configureSettings()``);
#. the default settings of the configuration, for the block type
   (``vivace_block.blocks``) and the block class
   (``vivace_block.blocks_by_class``, which wins over the type);
#. the settings of the block: those stored in a block object, or the key
   ``settings`` of the array passed to ``vivace_block_render()``;
#. the settings passed as second argument of ``vivace_block_render()``.

The first three levels define which settings exist. A setting of the last two
levels that none of them defines makes the resolution fail, see
:doc:`Twig Helpers </reference/twig_helpers>`. To resolve settings
differently, replace the context manager: implement
``Vivace\BlockBundle\Block\BlockContextManagerInterface`` and name the service
in the option ``context_manager``.

.. _block-loaders:

Block Loaders
-------------

The first argument of ``vivace_block_render()``, if it is not a block object,
goes to a chain of block loaders. The first loader that supports it returns the
block. The bundle's own loader supports arrays with a ``type`` and creates a
block of that type. Loaders of your own implement
``Vivace\BlockBundle\Block\BlockLoaderInterface`` and have the tag
``vivace.block.loader``:

* ``support()`` tells whether the loader handles a configuration (a string or
  an array);
* ``load()`` returns the block;
* ``exists()`` tells whether a block type exists; ``vivace_block_exists()``
  asks it.

The bundle's loader comes first and takes every array with a ``type``, so a
loader of your own handles other configurations, such as a name in a string.
This loader gives names to block types::

    // src/Block/Loader/NamedBlockLoader.php
    namespace App\Block\Loader;

    use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
    use Vivace\BlockBundle\Block\BlockLoaderInterface;
    use Vivace\BlockBundle\Model\Block;
    use Vivace\BlockBundle\Model\BlockInterface;
    use Vivace\BlockBundle\Model\EmptyBlock;

    #[AutoconfigureTag('vivace.block.loader')]
    final class NamedBlockLoader implements BlockLoaderInterface
    {
        private const TYPES = [
            'footer' => 'app.block.footer',
            'latest_posts' => 'app.block.latest_posts',
        ];

        public function support($configuration): bool
        {
            return \is_string($configuration);
        }

        public function load($configuration): BlockInterface
        {
            $type = self::TYPES[$configuration] ?? null;

            if (null === $type) {
                // render nothing instead of failing
                $block = new EmptyBlock();
                $block->setType('vivace.block.service.empty');

                return $block;
            }

            $block = new Block();
            $block->setId($configuration);
            $block->setName($configuration);
            $block->setType($type);

            return $block;
        }

        public function exists(string $type): bool
        {
            return \in_array($type, self::TYPES, true);
        }
    }

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render('footer') }}

.. caution::

    The bundle replaces the settings of a block that a loader returns with the
    settings of the call (the second argument and, for an array, its key
    ``settings``). A loader therefore cannot supply settings, and the settings
    of the call must fit every block the loader may return, the empty block
    included. To render a stored block with its stored settings, pass the
    block object to ``vivace_block_render()`` instead.

If no loader supports a configuration, the chain throws
``Vivace\BlockBundle\Exception\BlockNotFoundException``. A loader can throw it
too when it finds no block. The exception extends Symfony's
``NotFoundHttpException``, so it ends in a page "Not found" unless you catch
it. Return a block of the type ``vivace.block.service.empty``, as the loader
above does, when a missing block should simply not appear.

Disabled Blocks
---------------

Blocks have an ``enabled`` flag (``BlockInterface::getEnabled()``), but the
bundle does not check it: ``vivace_block_render()`` renders a block even if it
is disabled, and the container template renders disabled children too. If you
store blocks and use the flag to hide some of them, for example drafts, check
it yourself before rendering.

Keep in mind that a new ``Vivace\BlockBundle\Model\Block`` is disabled by
default. Blocks you create in code, for example in an
:doc:`event listener </reference/events>`, are rendered anyway.
