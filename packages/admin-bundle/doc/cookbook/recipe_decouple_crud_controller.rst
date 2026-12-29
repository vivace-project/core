Decoupling from the CRUD Controller
===================================

The actions of an admin do not have to be methods of a controller that
extends ``CRUDController``. Any controller can serve a route of an admin, as
long as it gets the admin of the request. There are two ways to get it.

Type-hinting the Admin
----------------------

An argument typed with ``Vivace\AdminBundle\Admin\AdminInterface``, or with
the class of an admin, receives the admin of the current route::

    // src/Controller/CarAdminController.php
    namespace App\Controller;

    use App\Admin\CarAdmin;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    use Symfony\Component\HttpFoundation\Request;

    final class CarAdminController
    {
        public function sold(CarAdmin $admin, Request $request): RedirectResponse
        {
            $car = $admin->getSubject();
            $admin->checkAccess('sold', $car);

            // ...

            $request->getSession()->getFlashBag()->add('vivace_flash_success', 'Sold.');

            return new RedirectResponse($admin->generateUrl('list'));
        }
    }

``getSubject()`` returns the object of the ``{id}`` in the URL and throws a
``LogicException`` if there is none. For an action that works for every
admin, type the argument with ``AdminInterface``::

    // src/Controller/ArchiveAdminController.php
    namespace App\Controller;

    use Symfony\Component\HttpFoundation\RedirectResponse;
    use Vivace\AdminBundle\Admin\AdminInterface;

    final class ArchiveAdminController
    {
        /**
         * @param AdminInterface<object> $admin
         */
        public function archive(AdminInterface $admin): RedirectResponse
        {
            // ...

            return new RedirectResponse($admin->generateUrl('list'));
        }
    }

The admin code comes from the ``_vivace_admin`` attribute of the request: the
routes of an admin have it as a default, and ``render(controller())`` passes
it as an attribute (see :doc:`/cookbook/recipe_custom_action`). A
``_vivace_admin`` in the query string or in the submitted data does not
count, so on a route without the attribute, such an argument gets no admin.
A route of your own outside ``configureRoutes()`` needs ``_vivace_admin``
with the code of the admin in its defaults.

The Admin Fetcher
-----------------

The ``Vivace\AdminBundle\Request\AdminFetcherInterface`` service returns the
admin of a request. It suits invokable controllers and services::

    // src/Controller/CarSoldAction.php
    namespace App\Controller;

    use Symfony\Component\HttpFoundation\RedirectResponse;
    use Symfony\Component\HttpFoundation\Request;
    use Vivace\AdminBundle\Request\AdminFetcherInterface;

    final class CarSoldAction
    {
        public function __construct(
            private AdminFetcherInterface $adminFetcher,
        ) {
        }

        public function __invoke(Request $request): RedirectResponse
        {
            $admin = $this->adminFetcher->get($request);
            $car = $admin->getSubject();
            $admin->checkAccess('sold', $car);

            // ...

            return new RedirectResponse($admin->generateUrl('list'));
        }
    }

The Routes
----------

Point the routes to the controllers with the ``_controller`` default in
``configureRoutes()``::

    // src/Admin/CarAdmin.php
    use App\Controller\CarAdminController;
    use App\Controller\CarSoldAction;
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection
            ->add('sold', $this->getRouterIdParameter().'/sold', [
                '_controller' => CarAdminController::class.'::sold',
            ], methods: ['POST'])
            ->add('sold_now', $this->getRouterIdParameter().'/sold-now', [
                '_controller' => CarSoldAction::class,
            ], methods: ['POST']);
    }

    protected function getAccessMapping(): array
    {
        return ['sold' => 'EDIT'];
    }

The controllers must be services, which they are with the default
``services.yaml`` of a Symfony application.

Templates
---------

The CRUD controller sets the Twig variables ``admin`` and ``base_template``
for its templates. A controller of your own passes them itself; the layout of
the admin is in its template registry. In a controller that extends Symfony's
``AbstractController``::

    // src/Controller/CarAdminController.php
    return $this->render('admin/car/sold.html.twig', [
        'admin' => $admin,
        'base_template' => $admin->getTemplateRegistry()->getTemplate('layout'),
        'action' => 'sold',
        'object' => $car,
    ]);

The admin never checks the access to an action of your own: call
``checkAccess()`` in every such action, as in the examples above.
