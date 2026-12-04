Events
======

Sometimes a template knows where something goes, but not what. Take comments:
a blog post has a place for them, but whether they come from your own comment
system or from an external service is up to another part of the application.
Block events fill such a place. The template dispatches an event, and the
listeners of the event add the blocks to render:

.. code-block:: html+twig

    {# templates/blog/post.html.twig #}
    <h1>{{ post.title }}</h1>
    <div>{{ post.content }}</div>

    {{ vivace_block_render_event('blog.comments', { target: post }) }}

``vivace_block_render_event()`` dispatches a ``Vivace\BlockBundle\Event\BlockEvent``
and renders the blocks that the listeners added to it. Without blocks, it
renders an empty string.

Listening to a Block Event
--------------------------

The name of the event that Symfony's event dispatcher sees has the prefix
``vivace.block.event.``: the call above dispatches
``vivace.block.event.blog.comments``. A listener adds one or more blocks to
the event::

    // src/EventListener/CommentBlockListener.php
    namespace App\EventListener;

    use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
    use Vivace\BlockBundle\Event\BlockEvent;
    use Vivace\BlockBundle\Model\Block;

    #[AsEventListener(event: 'vivace.block.event.blog.comments')]
    final class CommentBlockListener
    {
        public function __invoke(BlockEvent $event): void
        {
            $block = new Block();
            $block->setId(uniqid('', true));
            $block->setType('app.block.comments');
            $block->setSettings(['post' => $event->getSetting('target')]);

            $event->addBlock($block);
        }
    }

The second argument of ``vivace_block_render_event()`` is available in the
listener through ``getSettings()`` and ``getSetting()``. The blocks need a
block service for their type, here ``app.block.comments``, whose
``configureSettings()`` defines the setting ``post``. Give each block an id:
the base template uses it in the HTML id of the block, and the profiler lists
the blocks by it.

Events of the Admin
-------------------

The pages of the Vivace admin dispatch block events, so you can add blocks to
them without overriding their templates:

* ``vivace.admin.dashboard.top`` and ``vivace.admin.dashboard.bottom`` on the
  dashboard;
* ``vivace.admin.list.table.top`` and ``vivace.admin.list.table.bottom``
  around the table of a list, with the setting ``admin``;
* ``vivace.admin.edit.form.top`` and ``vivace.admin.edit.form.bottom`` around
  the form of the create and edit pages, with the settings ``admin`` and
  ``object``;
* ``vivace.admin.show.top`` and ``vivace.admin.show.bottom`` around the show
  page, with the settings ``admin`` and ``object``.

The listener of ``vivace.admin.edit.form.top`` listens to
``vivace.block.event.vivace.admin.edit.form.top``. Check the setting ``admin``
to add a block only to the pages of one admin::

    // src/EventListener/OrderNoticeListener.php
    namespace App\EventListener;

    use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
    use Vivace\BlockBundle\Event\BlockEvent;
    use Vivace\BlockBundle\Model\Block;

    #[AsEventListener(event: 'vivace.block.event.vivace.admin.edit.form.top')]
    final class OrderNoticeListener
    {
        public function __invoke(BlockEvent $event): void
        {
            if ('admin.order' !== $event->getSetting('admin')?->getCode()) {
                return;
            }

            $block = new Block();
            $block->setId('order-notice');
            $block->setType('vivace.block.service.text');
            $block->setSettings(['content' => '<p>Orders are locked after shipping.</p>']);

            $event->addBlock($block);
        }
    }

Events in the Profiler
----------------------

When a page dispatches block events, the menu item "Blocks" of the
:doc:`profiler </reference/profiler>` gets an asterisk. Its panel lists each
event with the name in the template, the name of the Symfony event, the
listeners and the blocks they added, so you can see which places a page offers
even when no listener fills them.
