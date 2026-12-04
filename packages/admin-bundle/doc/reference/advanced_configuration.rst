Advanced Configuration
======================

The Services of an Admin
------------------------

An admin works with a number of services: the model manager of its storage
bundle, the builders of its form, list, filters and show page, the security
handler and so on. The bundle injects them when it registers the admin:

============================== =====================================================
Dependency                     Default service
============================== =====================================================
``model_manager``              ``vivace.admin.manager.%manager_type%``
``data_source``                ``vivace.admin.data_source.%manager_type%``
``field_description_factory``  ``vivace.admin.field_description_factory.%manager_type%``
``form_contractor``            ``vivace.admin.builder.%manager_type%_form``
``show_builder``               ``vivace.admin.builder.%manager_type%_show``
``list_builder``               ``vivace.admin.builder.%manager_type%_list``
``datagrid_builder``           ``vivace.admin.builder.%manager_type%_datagrid``
``translator``                 ``translator``
``configuration_pool``         ``vivace.admin.pool``
``route_generator``            ``vivace.admin.route.default_generator``
``security_handler``           ``vivace.admin.security.handler`` (the configured one)
``menu_factory``               ``knp_menu.factory``
``route_builder``              ``vivace.admin.route.path_info``
``label_translator_strategy``  ``vivace.admin.label.strategy.native``
============================== =====================================================

``%manager_type%`` stands for the ``manager_type`` attribute of the service
tag, ``orm`` for ``vivace-project/admin-orm-bundle``.

To inject another service into an admin, set the dependency as an attribute
of its service tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.project:
            class: App\Admin\ProjectAdmin
            tags:
                - name: vivace.admin
                  model_class: App\Entity\Project
                  manager_type: orm
                  group: projects
                  label: Projects
                  label_translator_strategy: vivace.admin.label.strategy.underscore
                  route_builder: App\Route\ProjectRouteBuilder

or call its setter in the service definition. The setter is the name of the
dependency in camel case with the prefix ``set``:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.project:
            class: App\Admin\ProjectAdmin
            calls:
                - [setLabelTranslatorStrategy, ['@vivace.admin.label.strategy.underscore']]
                - [setRouteBuilder, ['@App\Route\ProjectRouteBuilder']]
            tags:
                - { name: vivace.admin, model_class: App\Entity\Project, manager_type: orm, group: projects, label: Projects }

A setter call wins over the tag attribute, the tag attribute over the
``default_admin_services`` of the configuration, which changes the services
of all admins (see :doc:`/cookbook/recipe_overwrite_admin_configuration`).

A Route Builder of Your Own
---------------------------

The route builder creates the routes of an admin; the default one,
``vivace.admin.route.path_info``, creates the standard routes described in
:doc:`routing`. A builder of your own implements
``Vivace\AdminBundle\Builder\RouteBuilderInterface``. Most builders start
with the routes of the default builder and change them::

    // src/Route/ProjectRouteBuilder.php
    namespace App\Route;

    use Symfony\Component\DependencyInjection\Attribute\Autowire;
    use Vivace\AdminBundle\Admin\AdminInterface;
    use Vivace\AdminBundle\Builder\RouteBuilderInterface;
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class ProjectRouteBuilder implements RouteBuilderInterface
    {
        public function __construct(
            #[Autowire(service: 'vivace.admin.route.path_info')]
            private RouteBuilderInterface $pathInfoBuilder,
        ) {
        }

        public function build(AdminInterface $admin, RouteCollectionInterface $collection): void
        {
            $this->pathInfoBuilder->build($admin, $collection);

            $collection->add('archive', $admin->getRouterIdParameter().'/archive');

            // no "Add new" button and no delete, without any other change
            $collection->remove('create');
            $collection->remove('delete');
        }
    }

Use it for one admin with the ``route_builder`` attribute of its tag, as
above, or for all admins with ``default_admin_services.route_builder``. For a
single admin, ``configureRoutes()`` in the admin class is usually simpler.

Subclasses
----------

An admin can manage a class hierarchy: a base class ``Person`` with the
subclasses ``Student`` and ``Teacher``, for example with Doctrine's
inheritance mapping. Pass the subclasses to the admin with
``setSubClasses``; the keys are the names of the subclasses in the
interface:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.person:
            class: App\Admin\PersonAdmin
            calls:
                - [setSubClasses, [{ student: App\Entity\Student, teacher: App\Entity\Teacher }]]
            tags:
                - { name: vivace.admin, model_class: App\Entity\Person, manager_type: orm, group: school, label: People }

The "Add new" button then offers one entry for each subclass, and the create
page creates an object of the chosen subclass (the query parameter
``subclass``). Add the fields of the subclasses depending on the object::

    // src/Admin/PersonAdmin.php
    namespace App\Admin;

    use App\Entity\Student;
    use App\Entity\Teacher;
    use Symfony\Component\Form\Extension\Core\Type\IntegerType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;

    final class PersonAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $subject = $this->getSubject();

            $form->add('name');

            if ($subject instanceof Teacher) {
                $form->add('course', TextType::class);
            } elseif ($subject instanceof Student) {
                $form->add('year', IntegerType::class);
            }
        }
    }

The Tab Menu
------------

The pages of an admin can show a tab menu below the title, for example with
links between the pages of an object and the lists of its child admins.
Build it in ``configureTabMenu()``. ``generateMenuUrl()`` returns the route
of an action in the form KnpMenu expects::

    // src/Admin/CustomerAdmin.php
    namespace App\Admin;

    use Knp\Menu\ItemInterface;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Admin\AdminInterface;

    final class CustomerAdmin extends AbstractAdmin
    {
        protected function configureTabMenu(ItemInterface $menu, string $action, ?AdminInterface $childAdmin = null): void
        {
            if (!\in_array($action, ['show', 'edit'], true) || !$this->hasSubject()) {
                return;
            }

            $id = $this->getUrlSafeIdentifier($this->getSubject());

            $menu->addChild('Customer', $this->generateMenuUrl('show', ['id' => $id]))
                ->setAttribute('icon', 'fas fa-user');

            if ($this->hasAccess('edit', $this->getSubject())) {
                $menu->addChild('Edit', $this->generateMenuUrl('edit', ['id' => $id]))
                    ->setAttribute('icon', 'fas fa-pen');
            }
        }
    }

The tab menu does not check permissions by itself: a link to a page the user
may not open is still shown. Check the access with ``hasAccess()``, as for the
edit link above.

The method of a child admin is not called: on the pages of a child admin, the
parent admin builds the tab menu, and ``$childAdmin`` is the child admin.

Dropdowns
~~~~~~~~~

An item with the attribute ``dropdown`` opens a dropdown with its children::

    // src/Admin/PostAdmin.php, in configureTabMenu()
    $menu->addChild('Comments', ['attributes' => ['dropdown' => true]]);

    $menu['Comments']->addChild('List', $this->generateMenuUrl('admin.comment.list', ['id' => $id]));
    $menu['Comments']->addChild('Add', $this->generateMenuUrl('admin.comment.create', ['id' => $id]));

To render the tab menu in another way, replace its template:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            tab_menu_template: admin/tab_menu.html.twig

Translations
~~~~~~~~~~~~

The labels of the tab menu are translated in the translation domain of the
admin. An item can use another domain and translation parameters with the
extras ``translation_domain`` and ``translation_params``; the children of an
item without a domain use the domain of their parent::

    // src/Admin/CustomerAdmin.php, in configureTabMenu()
    $menu->addChild('orders_of_customer', $this->generateMenuUrl('show', ['id' => $id]))
        ->setExtras([
            'translation_domain' => 'customers',
            'translation_params' => ['%name%' => $this->getSubject()->getName()],
        ]);

Links with Filters
~~~~~~~~~~~~~~~~~~

A tab can link to the list with filters set. ``getFilterParameters()`` returns
the current filters of the list; add or change some and pass them as
``filter`` parameter::

    // src/Admin/DeliveryAdmin.php
    use App\Entity\Delivery;
    use Knp\Menu\ItemInterface;
    use Vivace\AdminBundle\Admin\AdminInterface;
    use Vivace\AdminBundle\Form\Type\Operator\EqualOperatorType;

    protected function configureTabMenu(ItemInterface $menu, string $action, ?AdminInterface $childAdmin = null): void
    {
        if ('list' !== $action) {
            return;
        }

        $filterParameters = $this->getFilterParameters();
        $filterParameters['status'] = [
            'type' => EqualOperatorType::TYPE_EQUAL,
            'value' => Delivery::STATUS_OPEN,
        ];

        $menu->addChild('Open deliveries', [
            'uri' => $this->generateUrl('list', ['filter' => $filterParameters]),
        ]);
    }

The Action Buttons
------------------

The pages of an admin show buttons for the other actions at the top: on the
edit page, for example, the buttons to show the object, to see its history and
to go to the list. Add or remove buttons in ``configureActionButtons()``. Each
button is a template::

    // src/Admin/InvoiceAdmin.php
    protected function configureActionButtons(array $buttonList, string $action, ?object $object = null): array
    {
        if (\in_array($action, ['show', 'edit'], true) && null !== $object && $this->hasAccess('markPaid', $object)) {
            $buttonList['mark_paid'] = ['template' => 'admin/invoice/button_mark_paid.html.twig'];
        }

        // no button for the history
        unset($buttonList['history']);

        return $buttonList;
    }

The template renders a list item, with the variables ``admin``, ``action``
and ``object``:

.. code-block:: html+twig

    {# templates/admin/invoice/button_mark_paid.html.twig #}
    <li>
        <a class="vivace-action-element" href="{{ admin.generateObjectUrl('mark_paid', object) }}">
            <i class="fas fa-check" aria-hidden="true"></i>
            Mark as paid
        </a>
    </li>

With more than one button, the layout shows them in a dropdown "Actions".

Access to Custom Actions
------------------------

The admin checks the access to an action with a permission: ``edit`` needs
``EDIT``, ``list`` needs ``LIST`` and so on. Your own actions need an entry
in ``getAccessMapping()``; an action can require one permission or several::

    // src/Admin/ProjectAdmin.php
    protected function getAccessMapping(): array
    {
        return [
            'archive' => 'EDIT',
            'report' => ['LIST', 'EXPORT'],
        ];
    }

Check the access in the action with ``checkAccess()``, which throws an
``AccessDeniedException``, or test it with ``hasAccess()``::

    // src/Controller/ProjectAdminController.php
    namespace App\Controller;

    use App\Entity\Project;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Vivace\AdminBundle\Controller\CRUDController;

    /**
     * @extends CRUDController<Project>
     */
    final class ProjectAdminController extends CRUDController
    {
        public function archiveAction(Request $request): Response
        {
            $project = $this->assertObjectExists($request, true);
            // denied unless the user may edit this project
            $this->admin->checkAccess('archive', $project);

            // ...
        }

        public function reportAction(): Response
        {
            // denied unless the user may list and export
            $this->admin->checkAccess('report');

            // ...
        }
    }

With the role handler, a permission of your own, such as ``'archive' =>
'ARCHIVE'``, becomes a role of its own, ``ROLE_ADMIN_PROJECT_ARCHIVE`` (see
:doc:`security`).

A Security Handler of Your Own
------------------------------

For access rules that neither roles nor access control lists cover, write a
security handler. It implements
``Vivace\AdminBundle\Security\Handler\SecurityHandlerInterface``. This one
adds a rule to the configured handler, the service
``vivace.admin.security.handler``, and leaves everything else to it::

    // src/Security/Handler/ProjectSecurityHandler.php
    namespace App\Security\Handler;

    use App\Entity\Project;
    use Symfony\Component\DependencyInjection\Attribute\Autowire;
    use Vivace\AdminBundle\Admin\AdminInterface;
    use Vivace\AdminBundle\Security\Handler\SecurityHandlerInterface;

    final class ProjectSecurityHandler implements SecurityHandlerInterface
    {
        public function __construct(
            #[Autowire(service: 'vivace.admin.security.handler')]
            private SecurityHandlerInterface $defaultHandler,
        ) {
        }

        public function isGranted(AdminInterface $admin, $attributes, ?object $object = null): bool
        {
            // archived projects cannot be edited by anybody
            if ('EDIT' === $attributes && $object instanceof Project && $object->isArchived()) {
                return false;
            }

            return $this->defaultHandler->isGranted($admin, $attributes, $object);
        }

        public function getBaseRole(AdminInterface $admin): string
        {
            return $this->defaultHandler->getBaseRole($admin);
        }

        public function buildSecurityInformation(AdminInterface $admin): array
        {
            return $this->defaultHandler->buildSecurityInformation($admin);
        }

        public function createObjectSecurity(AdminInterface $admin, object $object): void
        {
            $this->defaultHandler->createObjectSecurity($admin, $object);
        }

        public function deleteObjectSecurity(AdminInterface $admin, object $object): void
        {
            $this->defaultHandler->deleteObjectSecurity($admin, $object);
        }
    }

``isGranted()`` gets the permission (``LIST``, ``EDIT``, ...) or a role, and
the object, or the admin itself for permissions that do not concern an object.
Use the handler for one admin with the ``security_handler`` attribute of its
tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.project:
            class: App\Admin\ProjectAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Project, manager_type: orm, label: Projects, security_handler: App\Security\Handler\ProjectSecurityHandler }

or for all admins with ``default_admin_services.security_handler``. Don't set
such a handler as ``vivace_admin.security.handler``: that option defines the
service ``vivace.admin.security.handler``, which the handler would then inject
into itself.

The Default Controller
----------------------

Admins without a ``controller`` attribute use the CRUD controller of the
bundle, the service ``vivace.admin.controller.crud``. To give them a
controller of your own, which extends
``Vivace\AdminBundle\Controller\CRUDController``, set it as the default:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        default_controller: App\Controller\AdminController

``make:vivace:admin`` uses this controller as the parent class of the
controllers it generates.
