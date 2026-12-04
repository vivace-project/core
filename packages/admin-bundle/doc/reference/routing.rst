Routing
=======

Every admin has its own routes: one for each of its actions. The admin
generates them from its model class; you can rename them, change their URLs,
add routes for your own actions and remove the ones you don't need.

The routes of all admins are loaded by the route import of type
``vivace_admin`` (see :doc:`/getting_started/installation`). To see the
routes of an admin with their names and paths, run:

.. code-block:: terminal

    $ php bin/console vivace:admin:explain admin.post

Route Names and URLs
--------------------

Route Names
~~~~~~~~~~~

By default, the route names of an admin start with ``admin_``, followed by the
vendor part of the model class and the class name below ``Entity\`` (or
``Document\``, ``Model\``), all in lower case and separated by underscores. For
the model class ``App\Entity\BlogPost`` the prefix is ``admin_app_blogpost``,
and the routes are ``admin_app_blogpost_list``, ``admin_app_blogpost_create``,
``admin_app_blogpost_edit`` and so on.

To use another prefix, override ``generateBaseRouteName()``. The admin adds an
underscore and the action name to it::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;

    final class PostAdmin extends AbstractAdmin
    {
        protected function generateBaseRouteName(bool $isChildAdmin = false): string
        {
            // routes: blog_post_list, blog_post_create, blog_post_edit, ...
            return 'blog_post';
        }
    }

If the model class has no ``Entity``, ``Document`` or ``Model`` namespace, the
admin cannot derive a prefix and throws a ``LogicException``; override the
method in that case.

The route names of a :doc:`child admin <child_admin>` start with the prefix
of its parent. For a child admin, the method is called with
``$isChildAdmin = true`` and its result is appended to the parent's prefix::

    // src/Admin/CommentAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;

    final class CommentAdmin extends AbstractAdmin
    {
        protected function generateBaseRouteName(bool $isChildAdmin = false): string
        {
            // as a child of PostAdmin: blog_post_comment_list, blog_post_comment_edit, ...
            return 'comment';
        }
    }

.. note::

    The route name is the internal name of a route. It has nothing to do with
    its URL.

URLs
~~~~

The URLs of an admin follow the same scheme, separated by slashes and with
hyphens instead of underscores: the model class ``App\Entity\BlogPost`` gives
``/app/blogpost``, so the list is at ``/admin/app/blogpost/list`` with the
usual prefix ``/admin`` of the route import. Override
``generateBaseRoutePattern()`` to choose another path::

    // src/Admin/PostAdmin.php
    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'post';
    }

The list is now at ``/admin/post/list`` and the edit page of the post 1 at
``/admin/post/1/edit``.

The path of a child admin is appended to the path of its parent, after the
identifier of the parent object. With ``post`` for the parent and ``comment``
for the child admin, the routes of the comments are
``/admin/post/{id}/comment/list`` and ``/admin/post/{id}/comment/{childId}/edit``.

Generating URLs
---------------

In a template of an admin, the ``admin`` variable generates the URLs of the
current admin. You only pass the action, not the route name:

.. code-block:: html+twig

    {# templates/admin/post/edit.html.twig #}
    <a href="{{ admin.generateUrl('list') }}">Posts</a>

    <a href="{{ admin.generateUrl('list', {page: 2}) }}">Posts, page 2</a>

    {# routes of one object, such as edit, show or delete, need the object #}
    <a href="{{ admin.generateObjectUrl('edit', object) }}">Edit</a>

For a route of another admin, use Symfony's ``path()`` function with the route
name:

.. code-block:: html+twig

    {# templates/admin/category/show.html.twig #}
    <a href="{{ path('admin_app_blogpost_list') }}">Posts</a>

In PHP, ``generateUrl()`` and ``generateObjectUrl()`` are methods of the admin
as well; outside an admin, get it from the ``vivace.admin.pool`` service
(``Vivace\AdminBundle\Admin\Pool`` for autowiring) with
``getAdminByAdminCode()``.

Adding Routes
-------------

Add the routes of your own actions in ``configureRoutes()``. Only the action
name is required; the second argument is the path below the path of the
admin, which defaults to the action name::

    // src/Admin/MediaAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class MediaAdmin extends AbstractAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            // /admin/app/media/import, route admin_app_media_import
            $collection->add('import');

            // /admin/app/media/{id}/download, for one object
            $collection->add('download', $this->getRouterIdParameter().'/download');
        }
    }

``getRouterIdParameter()`` returns the placeholder of the object identifier
(``{id}``, or ``{childId}`` in a child admin). The admin passes the remaining
arguments of ``add()`` to Symfony's ``Route``: defaults, requirements, options,
host, schemes, methods and condition. Named arguments keep this readable::

    // src/Admin/MediaAdmin.php, in configureRoutes()
    $collection->add(
        'publish',
        $this->getRouterIdParameter().'/publish',
        requirements: ['id' => '\d+'],
        methods: ['POST'],
    );

The Controller of an Action
~~~~~~~~~~~~~~~~~~~~~~~~~~~

A route of an admin calls the method of the admin's controller named after
the action, with the suffix ``Action``: ``import`` calls ``importAction()``,
``mark_paid`` calls ``markPaidAction()``. The default controller,
``Vivace\AdminBundle\Controller\CRUDController``, only has the standard
actions. Set your own controller, which extends it, with the ``controller``
attribute of the service tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.media:
            class: App\Admin\MediaAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Media, controller: App\Controller\MediaAdminController, manager_type: orm, label: Media }

::

    // src/Controller/MediaAdminController.php
    namespace App\Controller;

    use App\Entity\Media;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Vivace\AdminBundle\Controller\CRUDController;

    /**
     * @extends CRUDController<Media>
     */
    final class MediaAdminController extends CRUDController
    {
        public function importAction(Request $request): Response
        {
            // ...
        }
    }

To point a single route to another controller, set ``_controller`` in its
defaults; see :doc:`/cookbook/recipe_decouple_crud_controller`. The
:doc:`/cookbook/recipe_custom_action` recipe shows a complete action with its
route, controller, access check and buttons.

Removing Routes
---------------

Extending ``Vivace\AdminBundle\Admin\AbstractAdmin`` gives an admin these
routes:

* ``list``, ``create``, ``edit``, ``show``, ``delete``, ``batch`` and
  ``export``;
* ``history``, ``history_view_revision`` and ``history_compare_revisions``,
  if an audit reader serves the model class;
* ``acl``, if the admin uses the ACL security handler (see :doc:`security`).

The admin checks whether a route exists before it links to it. Removing a
route also removes its links and buttons: without the ``create`` route, there
is no "Add new" button.

Removing a Single Route
~~~~~~~~~~~~~~~~~~~~~~~

::

    // src/Admin/MediaAdmin.php
    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection->remove('delete');
    }

Removing All Routes Except Some
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

``clearExcept()`` keeps the routes you name, as an array or a single string::

    // src/Admin/MediaAdmin.php
    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        // only the list and the edit page
        $collection->clearExcept(['list', 'edit']);
    }

Removing All Routes
~~~~~~~~~~~~~~~~~~~

::

    // src/Admin/MediaAdmin.php
    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection->clear();
    }

Removing Routes of an Embedded Admin
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

An admin can be embedded in the form of another one, for example the tags in
the form of a post. ``hasParentFieldDescription()`` tells whether the admin is
used that way, for example to hide its "Add new" button there::

    // src/Admin/TagAdmin.php
    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        if ($this->hasParentFieldDescription()) {
            $collection->remove('create');
        }
    }

Restoring a Route
~~~~~~~~~~~~~~~~~

``restore()`` brings back a route that a parent class removed, here a
``MediaAdmin`` that is not ``final`` and removes the ``delete`` route::

    // src/Admin/DeletableMediaAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class DeletableMediaAdmin extends MediaAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            parent::configureRoutes($collection);

            $collection->restore('delete');
        }
    }

Persistent Parameters
---------------------

Some admins need the same query parameters on all their pages, for example a
context that filters the list and preselects a value in the form. Return them
from ``configurePersistentParameters()``; the admin adds them to every URL it
generates::

    // src/Admin/MediaAdmin.php
    protected function configurePersistentParameters(): array
    {
        if (!$this->hasRequest()) {
            return [];
        }

        return [
            'provider' => $this->getRequest()->query->get('provider'),
            'context' => $this->getRequest()->query->get('context', 'default'),
        ];
    }

``$admin->generateUrl('create')`` then returns
``/admin/app/media/create?context=default`` (parameters with the value
``null`` are left out). ``getPersistentParameter('context')`` returns the
value of one of them.

The Link of the Identifier in the List
--------------------------------------

The identifier field of a list links to the page of the object, by default the
show page. Use the ``route`` option of the field to link to another action,
for example the edit page::

    // src/Admin/PostAdmin.php
    use Vivace\AdminBundle\Datagrid\ListMapper;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('title', null, [
                'route' => ['name' => 'edit'],
            ]);
    }

The field shows no link if the admin has no such route or the user may not
access it. To change the default for all admins, set the option
``default_admin_route``:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            default_admin_route: edit
