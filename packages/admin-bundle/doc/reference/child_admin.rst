Child Admins
============

A child admin manages the objects that belong to an object of another admin.
Say you have a ``PlaylistAdmin`` and a ``VideoAdmin``, and each video belongs
to a playlist. If you declare the ``VideoAdmin`` as a child of the
``PlaylistAdmin``, the admin creates routes like
``/app/playlist/{id}/video/list`` for the videos of one playlist, and:

* the list, the export and the batch actions include only the videos of that
  playlist;
* a new video belongs to the playlist;
* the edit, show and delete pages refuse a video that does not belong to the
  playlist in the URL.

If the playlist in the URL does not exist, the pages of the child admin answer
with "404 Not Found", and so do the pages of a video that belongs to another
playlist.

Declaring a Child Admin
-----------------------

Call ``addChild()`` in the service definition of the parent admin. Its
arguments are the child admin and the property of the child model that refers
to the parent:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.video:
            class: App\Admin\VideoAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Video, manager_type: orm, label: Videos, show_in_dashboard: false }

        admin.playlist:
            class: App\Admin\PlaylistAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Playlist, manager_type: orm, label: Playlists }
            calls:
                - [addChild, ['@admin.video', 'playlist']]

The property can also be a path through other objects, like
``playlist.channel``, if the child model refers to the parent model only
indirectly. The association can be a many-to-one or a many-to-many
association. If you leave out the second argument, the admin still creates the
routes of the child admin, but it does not filter the list, the export or the
batch actions, does not set the parent on new objects and does not check
whether an object belongs to the parent in the URL; it only checks that the
parent exists.

``show_in_dashboard: false`` keeps the child admin out of the menu and the
dashboard: its pages only make sense for one playlist.

.. caution::

    Don't give the child admin a code that starts with the code of its parent
    followed by a dot (``admin.playlist.video`` for the child of
    ``admin.playlist``). The admin refers to the routes of a child admin by
    the code of the child followed by the action (``admin.video.list``) and
    would take such a name for a route of the parent admin.

Linking to the Child Admin
--------------------------

The admin does not link to the pages of a child admin on its own. Add the
links to the tab menu of the parent admin, which the edit and show pages of
the parent and all pages of the child admin display::

    // src/Admin/PlaylistAdmin.php
    namespace App\Admin;

    use Knp\Menu\ItemInterface as MenuItemInterface;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Admin\AdminInterface;

    final class PlaylistAdmin extends AbstractAdmin
    {
        protected function configureTabMenu(MenuItemInterface $menu, string $action, ?AdminInterface $childAdmin = null): void
        {
            if (null === $childAdmin && !\in_array($action, ['edit', 'show'], true)) {
                return;
            }

            if (!$this->hasSubject()) {
                return;
            }

            $id = $this->getUrlSafeIdentifier($this->getSubject());

            $menu->addChild('View Playlist', $this->generateMenuUrl('show', ['id' => $id]));

            if ($this->hasAccess('edit', $this->getSubject())) {
                $menu->addChild('Edit Playlist', $this->generateMenuUrl('edit', ['id' => $id]));
            }

            if ($this->getChild('admin.video')->hasAccess('list')) {
                $menu->addChild('Manage Videos', $this->generateMenuUrl('admin.video.list', ['id' => $id]));
            }
        }

        // ...
    }

On the pages of the child admin, the admin calls ``configureTabMenu()`` of the
parent with the child admin as ``$childAdmin``, and ``getSubject()`` returns
the playlist of the URL. The parent admin generates the URLs of the child
admin with the code of the child followed by the action.

Removing the Routes of the Standalone Admin
-------------------------------------------

Being a child admin is optional: the child admin is still a normal admin as
well, and the admin creates its own routes (``/app/video/list``, ...) besides
the routes below the parent. If you don't need them, remove them in
``configureRoutes()`` when the admin is not used as a child::

    // src/Admin/VideoAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class VideoAdmin extends AbstractAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            if ($this->isChild()) {
                return;
            }

            // the routes of the admin on its own
            $collection->clear();
        }

        // ...
    }

Using a Model in Two Admins
---------------------------

Sometimes you need the same model in a normal admin and in a child admin, for
example all orders in an ``OrderAdmin`` and the orders of one customer in a
``CustomerOrderAdmin`` below the ``CustomerAdmin``. Both admins generate their
route names and patterns from the model class, so the routes of the
``CustomerOrderAdmin`` on its own would replace the routes of the
``OrderAdmin``. Give the child admin its own route name and pattern for the
case where it is not a child::

    // src/Admin/CustomerOrderAdmin.php
    namespace App\Admin;

    final class CustomerOrderAdmin extends OrderAdmin
    {
        protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
        {
            return $isChildAdmin ? 'order' : '/app/orders-of-customers';
        }

        protected function generateBaseRouteName(bool $isChildAdmin = false): string
        {
            return $isChildAdmin ? 'order' : 'admin_app_orders_of_customers';
        }
    }

As a child, the admin keeps the usual names: its routes are
``/app/customer/{id}/order/list`` and ``admin_app_customer_order_list``.

To let the ``OrderAdmin`` handle the links to orders elsewhere in the admin
(for example in the list of invoices), give its service tag the attribute
``default: true``; it makes the ``OrderAdmin`` the admin of the ``Order``
class.

Nesting Child Admins
--------------------

You can nest admins as deep as you need. To add comments to the videos, add a
``CommentAdmin`` as a child of the ``VideoAdmin`` in the same way. The id of
the playlist is then the route parameter ``id``, the id of the video
``childId`` and the id of the comment ``childChildId``.

The checks apply to every level of the URL: the pages of a comment answer with
"404 Not Found" if the comment does not belong to the video or the video does
not belong to the playlist. The list and the create page of the comments, and
their export and batch actions, check the video and the playlist in the same
way.

Actions of Your Own
-------------------

The checks are part of the actions of the CRUD controller. In an action of
your own in the controller of a child admin (see
:doc:`/cookbook/recipe_custom_action`), call ``assertObjectExists()``, which
answers with "404 Not Found" if an object in the URL does not exist, and
``checkParentChildAssociation()``, which does the same if the object does not
belong to its parents::

    // src/Controller/VideoAdminController.php
    public function publishAction(Request $request): Response
    {
        $video = $this->assertObjectExists($request, true);
        \assert($video instanceof Video);
        $this->checkParentChildAssociation($request, $video);
        $this->admin->checkAccess('publish', $video);

        // ...
    }
