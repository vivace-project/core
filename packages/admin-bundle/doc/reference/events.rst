Events
======

Besides :doc:`extensions`, the admin dispatches events through Symfony's event
dispatcher. A listener receives the events of all admins, so it suits code
that is not tied to particular admins, for example logging. An admin
extension, ``vivace.admin.event.extension``, dispatches them for every admin.

Configuration Events
--------------------

``Vivace\AdminBundle\Event\ConfigureEvent`` is dispatched when an admin
configures its form, list, filters or show page, after the admin's own
``configure*()`` method:

* ``vivace.admin.event.configure.form``
* ``vivace.admin.event.configure.list``
* ``vivace.admin.event.configure.datagrid``
* ``vivace.admin.event.configure.show``

``getAdmin()`` returns the admin, ``getMapper()`` the mapper, so a listener can
add or remove fields::

    // src/EventListener/NoteFieldListener.php
    namespace App\EventListener;

    use App\Model\NotableInterface;
    use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
    use Vivace\AdminBundle\Event\ConfigureEvent;
    use Vivace\AdminBundle\Form\FormMapper;

    #[AsEventListener(event: 'vivace.admin.event.configure.form')]
    final class NoteFieldListener
    {
        public function __invoke(ConfigureEvent $event): void
        {
            $mapper = $event->getMapper();

            if ($mapper instanceof FormMapper && is_a($event->getAdmin()->getClass(), NotableInterface::class, true)) {
                $mapper->add('note');
            }
        }
    }

Persistence Events
------------------

``Vivace\AdminBundle\Event\PersistenceEvent`` is dispatched when an admin
creates, updates or deletes an object, before and after the model manager
writes it:

* ``vivace.admin.event.persistence.pre_persist``
* ``vivace.admin.event.persistence.post_persist``
* ``vivace.admin.event.persistence.pre_update``
* ``vivace.admin.event.persistence.post_update``
* ``vivace.admin.event.persistence.pre_remove``
* ``vivace.admin.event.persistence.post_remove``

``getAdmin()`` returns the admin, ``getObject()`` the object and ``getType()``
the part after the last dot, such as ``pre_update``. The events are
dispatched together with the :doc:`saving hooks <saving_hooks>` of the admin,
so they also cover inline editing in the list, but not batch actions that
change objects with a query.

Query Event
-----------

``Vivace\AdminBundle\Event\ConfigureQueryEvent`` is dispatched as
``vivace.admin.event.configure.query`` whenever an admin creates the query of
its objects, for example for its list, the export and batch actions.
``getAdmin()`` returns the admin and ``getProxyQuery()`` the query, so a
listener can add conditions to it. ``getContext()`` currently always returns
``list``.

Batch Action Event
------------------

``Vivace\AdminBundle\Event\BatchActionEvent`` is dispatched as
``vivace.admin.event.batch_action.pre_batch_action`` before a batch action
runs. ``getActionName()`` returns the name of the batch action,
``getProxyQuery()`` the query, ``getIdx()`` the identifiers of the selected
objects (by reference, so a listener can remove some) and ``isAllElements()``
whether the user selected all elements of the list.

Menu Event
----------

``Vivace\AdminBundle\Event\ConfigureMenuEvent`` is dispatched as
``vivace.admin.event.configure.menu.sidebar`` (the constant
``ConfigureMenuEvent::SIDEBAR``) after the menu of the sidebar is built.
``getMenu()`` returns the menu, ``getFactory()`` the KnpMenu factory. See
:doc:`/cookbook/recipe_knp_menu` for an example.

Block Events
------------

The templates of the admin render block events at fixed places, so you can
add blocks there without overriding a template:

* ``vivace.admin.dashboard.top`` and ``vivace.admin.dashboard.bottom``, on
  the dashboard;
* ``vivace.admin.list.table.top`` and ``vivace.admin.list.table.bottom``,
  around the table of a list (with the setting ``admin``);
* ``vivace.admin.edit.form.top`` and ``vivace.admin.edit.form.bottom``,
  around the create and edit form (with ``admin`` and ``object``);
* ``vivace.admin.show.top`` and ``vivace.admin.show.bottom``, on the show page
  (with ``admin`` and ``object``).

VivaceBlockBundle dispatches each of them as a ``Vivace\BlockBundle\Event\BlockEvent``
named ``vivace.block.event.`` followed by the name, for example
``vivace.block.event.vivace.admin.show.top``. A listener adds blocks to the
event, which the template renders::

    // src/EventListener/OrderNoticeListener.php
    namespace App\EventListener;

    use App\Entity\Order;
    use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
    use Vivace\BlockBundle\Event\BlockEvent;
    use Vivace\BlockBundle\Model\Block;

    #[AsEventListener(event: 'vivace.block.event.vivace.admin.show.top')]
    final class OrderNoticeListener
    {
        public function __invoke(BlockEvent $event): void
        {
            if (!$event->getSetting('object') instanceof Order) {
                return;
            }

            $block = new Block();
            $block->setType('vivace.block.service.text');
            $block->setSettings(['content' => '<div class="alert alert-info">Orders are shipped on weekdays.</div>']);

            $event->addBlock($block);
        }
    }

See the documentation of `VivaceBlockBundle`_ for blocks and block events.

.. _`VivaceBlockBundle`: https://github.com/vivace-project/block-bundle
