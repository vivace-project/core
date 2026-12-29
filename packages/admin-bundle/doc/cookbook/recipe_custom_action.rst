Creating a Custom Admin Action
==============================

This recipe adds an action "Clone" to an admin of cars: it asks for
confirmation and then creates a copy of a car. An action of your own needs
four things:

* a route, added in the admin class;
* a controller action, in a controller that extends the CRUD controller of
  the bundle;
* a permission, so the admin can check the access;
* buttons that lead to the action, in the list and on the pages of an object.

The example assumes an admin ``App\Admin\CarAdmin`` for the entity
``App\Entity\Car`` that is already set up.

The Controller
--------------

Create a controller that extends ``Vivace\AdminBundle\Controller\CRUDController``.
The action is a method named after the action with the suffix ``Action``.

A ``GET`` request shows the question, a ``POST`` request with a valid CSRF
token clones the car. An action that changes data should never run on a
plain ``GET`` request: links can be followed by browsers, crawlers and
prefetching. ::

    // src/Controller/CarAdminController.php
    namespace App\Controller;

    use App\Entity\Car;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Vivace\AdminBundle\Controller\CRUDController;

    /**
     * @extends CRUDController<Car>
     */
    final class CarAdminController extends CRUDController
    {
        private const CSRF_INTENTION = 'app.car.clone';

        public function cloneAction(Request $request): Response
        {
            // the car of the {id} in the URL; a 404 page if there is none
            $car = $this->assertObjectExists($request, true);
            \assert($car instanceof Car);
            $this->admin->checkAccess('clone', $car);

            if (!$request->isMethod(Request::METHOD_POST)) {
                return $this->render('admin/car/clone.html.twig', [
                    'object' => $car,
                    'action' => 'clone',
                    'csrf_token' => $this->getCsrfToken(self::CSRF_INTENTION),
                ]);
            }

            $this->validateCsrfToken($request, self::CSRF_INTENTION);

            $clone = clone $car;
            $clone->setName($car->getName().' (copy)');
            $this->admin->create($clone);

            $this->addFlash('vivace_flash_success', \sprintf(
                '"%s" was cloned.',
                $this->escapeHtml($car->getName()),
            ));

            return new RedirectResponse($this->admin->generateObjectUrl('edit', $clone));
        }
    }

``$this->admin`` is the admin of the current request. ``create()`` saves the
clone like the create page does, with the saving hooks of the admin and its
extensions. Cloning a Doctrine entity copies its identifier too, so reset it
in the entity::

    // src/Entity/Car.php
    public function __clone()
    {
        $this->id = null;
    }

To go back to the list with the filters the user had set, redirect with
``$this->redirectToList()`` instead.

.. caution::

    The layout of the admin renders flash messages as HTML, without escaping
    them. That applies to the ``vivace_flash_*`` types and also to the
    ``success``, ``warning`` and ``error`` messages that other parts of your
    application add. If a message contains data that users entered, like the
    name of the car, escape it first, as the action above does with
    ``escapeHtml()`` of the CRUD controller.

The template of the question extends ``base_template``, the layout of the
admin, which the controller sets as a Twig global together with ``admin``.
Its ``content`` block is the content of the page; the form posts to the same
action:

.. code-block:: html+twig

    {# templates/admin/car/clone.html.twig #}
    {% extends base_template %}

    {% block title %}Clone {{ admin.toString(object) }}{% endblock %}

    {% block content %}
        <div class="box box-primary">
            <div class="box-body">
                Do you want to create a copy of "{{ admin.toString(object) }}"?
            </div>
            <div class="box-footer">
                <form method="post" action="{{ admin.generateObjectUrl('clone', object) }}">
                    <input type="hidden" name="_vivace_csrf_token" value="{{ csrf_token }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-clone" aria-hidden="true"></i> Clone
                    </button>
                    <a class="btn btn-default" href="{{ admin.generateObjectUrl('show', object) }}">Cancel</a>
                </form>
            </div>
        </div>
    {% endblock %}

The markup follows the admin's own layout (AdminLTE 2, Bootstrap 3). With
``vivace-project/adminlte-theme-bundle``, use Bootstrap 5 classes instead, for
example ``card`` instead of ``box`` and ``btn-outline-secondary`` instead of
``btn-default``.

.. tip::

    The bundle's ``action`` template (``@VivaceAdmin/CRUD/action.html.twig``)
    is a starting point for such pages: it extends the layout, renders the
    action buttons and the tab menu and leaves the ``content`` block to you.

The Admin
---------

Tell the admin to use the controller with the ``controller`` attribute of its
service tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.car:
            class: App\Admin\CarAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Car, controller: App\Controller\CarAdminController, manager_type: orm, group: fleet, label: Cars }

Then add the route, the permission and the buttons in the admin class::

    // src/Admin/CarAdmin.php
    namespace App\Admin;

    use App\Entity\Car;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    /**
     * @extends AbstractAdmin<Car>
     */
    final class CarAdmin extends AbstractAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            // /admin/app/car/{id}/clone, route admin_app_car_clone
            $collection->add('clone', $this->getRouterIdParameter().'/clone', methods: ['GET', 'POST']);
        }

        protected function getAccessMapping(): array
        {
            // whoever may create cars may clone them
            return ['clone' => 'CREATE'];
        }

        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->addIdentifier('name')
                ->add('engine')
                ->add(ListMapper::NAME_ACTIONS, null, [
                    'actions' => [
                        'show' => [],
                        'edit' => [],
                        'clone' => ['template' => 'admin/car/list__action_clone.html.twig'],
                    ],
                ]);
        }

        protected function configureActionButtons(array $buttonList, string $action, ?object $object = null): array
        {
            if (\in_array($action, ['show', 'edit'], true) && null !== $object && $this->hasAccess('clone', $object)) {
                $buttonList['clone'] = ['template' => 'admin/car/button_clone.html.twig'];
            }

            return $buttonList;
        }
    }

``getRouterIdParameter()`` puts the identifier into the path. Without it,
``$collection->add('clone')`` creates the route ``/admin/app/car/clone``,
which works with ``?id=1`` in the query string.

With the role security handler, the permission ``CREATE`` means the role
``ROLE_ADMIN_CAR_CREATE``. A permission of its own, ``'clone' => 'CLONE'``,
would need ``ROLE_ADMIN_CAR_CLONE`` (see :doc:`/reference/security`).

The button in the list renders a link for each row; the template gets the
row's object as ``object``:

.. code-block:: html+twig

    {# templates/admin/car/list__action_clone.html.twig #}
    {% if admin.hasRoute('clone') and admin.hasAccess('clone', object) %}
        <a href="{{ admin.generateObjectUrl('clone', object) }}" class="btn btn-sm btn-default" title="Clone">
            <i class="fas fa-clone" aria-hidden="true"></i> Clone
        </a>
    {% endif %}

The action button of the show and edit pages is a list item:

.. code-block:: html+twig

    {# templates/admin/car/button_clone.html.twig #}
    <li>
        <a class="vivace-action-element" href="{{ admin.generateObjectUrl('clone', object) }}">
            <i class="fas fa-clone" aria-hidden="true"></i> Clone
        </a>
    </li>

Clear the cache after adding the route (see
:doc:`/reference/troubleshooting`), then run ``php bin/console
vivace:admin:explain admin.car``: it lists the new route.

An Action Without an Object
---------------------------

An action can also concern the admin as a whole, for example an import. Its
route has no identifier::

    // src/Admin/CarAdmin.php
    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection->add('import');
    }

    protected function getAccessMapping(): array
    {
        return ['import' => 'CREATE'];
    }

::

    // src/Controller/CarAdminController.php
    public function importAction(Request $request): Response
    {
        $this->admin->checkAccess('import');

        // the import
    }

Show a button next to the "Add new" button of the list with
``configureActionButtons()`` and the action ``list``::

    // src/Admin/CarAdmin.php
    protected function configureActionButtons(array $buttonList, string $action, ?object $object = null): array
    {
        if ('list' === $action && $this->hasAccess('import')) {
            $buttonList['import'] = ['template' => 'admin/car/button_import.html.twig'];
        }

        return $buttonList;
    }

.. code-block:: html+twig

    {# templates/admin/car/button_import.html.twig #}
    <li>
        <a class="vivace-action-element" href="{{ admin.generateUrl('import') }}">
            <i class="fas fa-file-import" aria-hidden="true"></i> Import
        </a>
    </li>

The block of the admin on the dashboard shows its "Add new" and "List"
actions. Add your own with ``configureDashboardActions()``, as a template or
as an array with a label, a translation domain, a URL and an icon. The icon
is given as CSS classes, like all icons of the admin::

    // src/Admin/CarAdmin.php
    protected function configureDashboardActions(array $actions): array
    {
        if ($this->hasRoute('import') && $this->hasAccess('import')) {
            $actions['import'] = [
                'label' => 'Import',
                'translation_domain' => 'messages',
                'url' => $this->generateUrl('import'),
                'icon' => 'fas fa-file-import',
            ];
        }

        return $actions;
    }

Rendering an Action in a Template
---------------------------------

To render an action of an admin controller inside another page with Twig's
``render(controller())``, pass the admin code as ``_vivace_admin``. The
routing normally sets this attribute; without it, the controller cannot find
its admin and fails with the message that there is no ``_vivace_admin``
defined for the current route:

.. code-block:: html+twig

    {# templates/admin/car/show.html.twig #}
    {{ render(controller('App\\Controller\\CarAdminController::statisticsAction', {
        _vivace_admin: 'admin.car',
    })) }}

See also :doc:`/cookbook/recipe_decouple_crud_controller` for actions in
controllers that do not extend the CRUD controller.
