Configuration
=============

VivaceBlockBundle works without configuration. Its options live under the
``vivace_block`` key and mostly concern settings and templates shared by many
blocks.

Registering Block Services
--------------------------

A block service is a service with the tag ``vivace.block``. Its service id is
the type of the block, the name you render it by. With autoconfiguration, add
the attribute ``AutoconfigureTag`` to the class; its type is then the class
name::

    // src/Block/LatestPostsBlockService.php
    namespace App\Block;

    use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
    use Vivace\BlockBundle\Block\Service\AbstractBlockService;

    #[AutoconfigureTag('vivace.block')]
    final class LatestPostsBlockService extends AbstractBlockService
    {
        // ...
    }

Or register it in ``config/services.yaml`` with a service id of your choice:

.. code-block:: yaml

    # config/services.yaml
    services:
        app.block.latest_posts:
            class: App\Block\LatestPostsBlockService
            tags: [vivace.block]

Use one of the two ways for a class, not both, or the block exists twice
under two types. :doc:`Your First Block </reference/your_first_block>` shows a
complete block service.

.. _block-contexts:

Contexts
--------

A context is a group of block services, for example the blocks that fit into a
sidebar. Contexts don't change how a block is rendered. They select the block
services that the form type ``Vivace\BlockBundle\Form\Type\ServiceListType``
offers as choices (its required option ``context``), and the ones that
``debug:vivace:block --context=<name>`` lists.

A block service gets its contexts from the attribute ``context`` of its tags;
repeat the tag for several contexts:

.. code-block:: yaml

    # config/services.yaml
    services:
        app.block.latest_posts:
            class: App\Block\LatestPostsBlockService
            tags:
                - { name: vivace.block, context: sidebar }
                - { name: vivace.block, context: dashboard }

For a block service whose tags name no context, such as the blocks of this
bundle and of the Vivace admin, set its contexts in the configuration under
``blocks``:

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        blocks:
            vivace.block.service.rss:
                contexts: [dashboard]

A block service whose tags name no context and that has no contexts in the
configuration gets the contexts of ``default_contexts``:

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        default_contexts: [sidebar]

The contexts of the tags win: for a block service whose tags name a context,
the contexts in the configuration have no effect. An empty list of
``contexts`` counts as none, so the block service gets ``default_contexts``.
To take a block out of the choices of a form, give it contexts that the form
does not use.

Default Settings
----------------

The settings of a block have defaults, which its block service defines. The
configuration overrides them for a block type (``blocks``) or for a block
class (``blocks_by_class``, the class of the block model such as
``Vivace\BlockBundle\Model\Block``). It can also add settings that the block
service does not define itself, like ``css_class`` below, which the template
of the block can use:

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        blocks:
            app.block.latest_posts:
                settings:
                    limit: 3
                    css_class: 'sidebar-box'
        blocks_by_class:
            App\Entity\Block:
                settings:
                    css_class: 'cms-box'

The values must be scalars. When both apply to a block, the settings of its
class win over the settings of its type. Settings passed when you render the
block and settings stored in a block win over all defaults, see
:ref:`How Settings Are Resolved <block-settings>`.

Templates of All Blocks
-----------------------

The templates of blocks extend a base template, which Twig knows as
``vivace_block.templates.block_base``. It wraps the block in a ``<div>`` with
the id ``cms-block-<id>`` and the CSS classes ``cms-block cms-block-element``.
The container block uses ``vivace_block.templates.block_container``. To change
them, set both:

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        templates:
            block_base: 'block/base.html.twig'
            block_container: 'block/container.html.twig'

When ``block_base`` is not set, both are the templates of the bundle
(``@VivaceBlock/Block/block_base.html.twig`` and
``@VivaceBlock/Block/block_container.html.twig``).

Containers
----------

A container is a block that renders other blocks, its children. The option
``container.types`` lists the block types that are containers: the profiler
counts them apart from the other blocks, and ``ServiceListType`` leaves them
out unless its option ``include_containers`` is ``true``.
``container.templates`` lists the templates that the edit form of the
container block offers, as label and template.

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        container:
            types: [vivace.block.service.container]
            templates:
                'VivaceBlockBundle default template': '@VivaceBlock/Block/block_container.html.twig'

Full Configuration
------------------

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        # see the profiler page
        profiler:
            enabled: '%kernel.debug%'
            template: '@VivaceBlock/Profiler/block.html.twig'

        # the contexts of the block services whose tags name none
        default_contexts: []

        # the service that loads blocks and resolves their settings
        context_manager: vivace.block.context_manager.default

        templates:
            block_base: null
            block_container: null

        container:
            types: [vivace.block.service.container]
            templates:
                'VivaceBlockBundle default template': '@VivaceBlock/Block/block_container.html.twig'

        # configuration per block type
        blocks:
            app.block.latest_posts:
                # the contexts of a block service whose tags name none, see
                # "Contexts"
                contexts: []
                # templates to offer for the block, as name and template; the
                # template block (vivace.block.service.template) offers them
                # in its edit form, the other blocks of the bundle don't use
                # them
                templates:
                    - { name: 'Simple', template: 'block/latest_posts_simple.html.twig' }
                    - { name: 'Big', template: 'block/latest_posts_big.html.twig' }
                # default settings, which override the defaults of the block
                # service
                settings: {}
                # see the exception strategy page
                exception:
                    filter: null
                    renderer: null

        # default settings per class of the block model
        blocks_by_class:
            App\Entity\Block:
                settings: {}

        # see the exception strategy page
        exception:
            default:
                filter: debug_only
                renderer: throw
            filters:
                debug_only: vivace.block.exception.filter.debug_only
                ignore_block_exception: vivace.block.exception.filter.ignore_block_exception
                keep_all: vivace.block.exception.filter.keep_all
                keep_none: vivace.block.exception.filter.keep_none
            renderers:
                inline: vivace.block.exception.renderer.inline
                inline_debug: vivace.block.exception.renderer.inline_debug
                throw: vivace.block.exception.renderer.throw

The :doc:`profiler </reference/profiler>` and the
:doc:`exception strategy </reference/exceptions>` have pages of their own.
