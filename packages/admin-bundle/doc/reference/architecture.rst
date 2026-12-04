Architecture
============

The architecture of the bundle is inspired by the `Django admin`_. This
chapter explains the parts you met in
:doc:`Creating an Admin </getting_started/creating_an_admin>` in more depth:
the admin class, its service, the CRUD controller, field descriptions,
templates and the pool.

The Admin Class
---------------

An admin class maps a model to the pages of the admin. It defines what each
page shows for this model:

=================  ==============================================================
Part               Configured in
=================  ==============================================================
list               ``configureListFields()``: the columns of the list
filter             ``configureDatagridFilters()``: the filters of the list
form               ``configureFormFields()``: the fields to create and edit objects
show               ``configureShowFields()``: the fields of the show page
batch actions      ``configureBatchActions()``: actions on several selected objects
=================  ==============================================================

Extend ``Vivace\AdminBundle\Admin\AbstractAdmin`` to write an admin class. Any
other implementation of ``Vivace\AdminBundle\Admin\AdminInterface`` works as
well, but ``AbstractAdmin`` implements everything an admin needs and leaves
you the methods to override. Besides the ones above, these are the most
common:

``toString()``
    The string representation of an object in messages, titles and
    breadcrumbs.
``configureRoutes()``
    Adds or removes routes, see :doc:`Routing </reference/routing>`.
``configureQuery()``
    Changes the query of the list, for example to hide some objects.
``configureDefaultSortValues()`` and ``configureDefaultFilterValues()``
    The sorting and the filter values of a list before the user changes them.
``configureExportFields()``
    The fields of the export, see :doc:`The Export Action </reference/action_export>`.
``configureTabMenu()``
    The tab menu of the edit and show pages, see :doc:`Child Admins </reference/child_admin>`.
``configureActionButtons()`` and ``configureDashboardActions()``
    The buttons of the pages and the actions of the dashboard.
``configureFormOptions()``
    The options of the root form, for example its validation groups.
``configurePersistentParameters()``
    Request parameters that all links of the admin keep.
``alterNewInstance()`` and ``alterObject()``
    Change a new object before the form uses it, or an object the admin loads
    by its id.
``prePersist()``, ``preUpdate()``, ``preRemove()`` and the other hooks
    Run code before and after saving, see :doc:`Saving Hooks </reference/saving_hooks>`.

An admin class is a service. Its constructor can receive other services like
any autowired service; call the constructor of the parent class without
arguments::

    // src/Admin/CustomerAdmin.php
    namespace App\Admin;

    use App\Repository\CustomerRepository;
    use Vivace\AdminBundle\Admin\AbstractAdmin;

    final class CustomerAdmin extends AbstractAdmin
    {
        public function __construct(
            private readonly CustomerRepository $customers,
        ) {
            parent::__construct();
        }

        // ...
    }

The Services of an Admin
------------------------

Each admin works with a set of services. A compiler pass of the bundle injects
them through setters, based on the ``manager_type`` of the admin (``orm`` for
``vivace-project/admin-orm-bundle``):

=============================  =====================================================  ==============================================================
Tag attribute and setter       Default service                                        Task
=============================  =====================================================  ==============================================================
``model_manager``              ``vivace.admin.manager.orm``                           Loads, saves and deletes objects in the persistence layer
``data_source``                ``vivace.admin.data_source.orm``                       Creates the iterator of the export
``field_description_factory``  ``vivace.admin.field_description_factory.orm``         Creates the field descriptions
``form_contractor``            ``vivace.admin.builder.orm_form``                      Builds the forms of the create and edit pages
``show_builder``               ``vivace.admin.builder.orm_show``                      Builds the fields of the show page
``list_builder``               ``vivace.admin.builder.orm_list``                      Builds the columns of the list
``datagrid_builder``           ``vivace.admin.builder.orm_datagrid``                  Builds the filters and the pager of the list
``translator``                 ``translator``                                         Translates labels and messages
``configuration_pool``         ``vivace.admin.pool``                                  Knows all admins (see `The Pool`_)
``route_generator``            ``vivace.admin.route.default_generator``               Generates the URLs of the admin
``security_handler``           ``vivace.admin.security.handler``                      Decides which actions a user may perform
``menu_factory``               ``knp_menu.factory``                                   Creates the menus, e.g. the tab menu
``route_builder``              ``vivace.admin.route.path_info``                       Builds the routes of the admin
``label_translator_strategy``  ``vivace.admin.label.strategy.native``                 Turns field names into labels
=============================  =====================================================  ==============================================================

``vivace.admin.security.handler`` is an alias of the handler you configured
(see :doc:`Configuration </reference/configuration>`).

You can replace each service for one admin, either with the tag attribute of
the same name or with a call of the setter (``setModelManager()``,
``setLabelTranslatorStrategy()``, ...), or for all admins with the option
``default_admin_services`` of the configuration. A setter call wins over the
tag attribute, and the tag attribute wins over ``default_admin_services``:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.post:
            class: App\Admin\PostAdmin
            calls:
                - [setLabelTranslatorStrategy, ['@vivace.admin.label.strategy.underscore']]
            tags:
                - { name: vivace.admin, model_class: App\Entity\Post, manager_type: orm, group: 'Content', label: 'Post' }

``vivace.admin.label.strategy.underscore`` is a service of the bundle, but you
can use a service of your own as well. The same with a tag attribute:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.post:
            class: App\Admin\PostAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Post, manager_type: orm, label_translator_strategy: vivace.admin.label.strategy.underscore }

Tag Attributes
--------------

The ``vivace.admin`` tag accepts these attributes, besides the services of
the table above:

==========================  ===========================================================================
Attribute                   Description
==========================  ===========================================================================
``model_class``             The class of the model. Required.
``manager_type``            The storage bundle: ``orm``. Required.
``code``                    The code of the admin. Default: the service id.
``label``                   The label in the menu, the dashboard and the breadcrumbs.
``translation_domain``      The translation domain of the labels of the admin. Default:
                            ``options.default_translation_domain``, or ``messages``.
``controller``              The controller of the admin. Default: ``default_controller``
                            (``vivace.admin.controller.crud``).
``group``                   The group in the menu and on the dashboard. Default:
                            ``options.default_group`` (``default``).
``icon``                    The icon of the group; only the first admin of a group sets it.
``item_icon``               The icon of the menu item of the admin.
``on_top``                  Shows the group as a single menu item without a submenu; only for
                            groups with one admin.
``keep_open``               Keeps the group open in the menu.
``priority``                Orders the groups and the admins in the menu (higher first), unless
                            ``sort_admins`` or ``dashboard.groups`` define the order.
``show_in_dashboard``       ``false`` keeps the admin out of the menu and the dashboard, for
                            example for child admins. Default: ``true``.
``default``                 ``true`` makes the admin the default admin of its model class, when
                            several admins manage the same class.
``global_search``           ``false`` leaves the admin out of the global search.
``pager_type``              ``default`` or ``simple``, see
                            :doc:`Large Datasets </cookbook/recipe_improve_performance_large_datasets>`.
``persist_filters``         Keeps the filters of the list, see
                            :doc:`Persisting Filters </cookbook/recipe_persisting_filters>`.
``filter_persister``        The service that keeps the filters.
``show_mosaic_button``      Shows the button of the mosaic view in the list.
==========================  ===========================================================================

.. note::

    ``pager_type`` is the only attribute that ``default_admin_services`` overrides:
    when the configuration sets a pager type, it applies to all admins, whatever
    their tag says.

The CRUD Controller
-------------------

``Vivace\AdminBundle\Controller\CRUDController`` contains the actions of the
admin: list, create, edit, show, delete, batch, export, history and ACL. It
uses the admin class to decide what to do, for example which fields the edit
form has. Inside the controller, the admin of the current request is in the
``$this->admin`` property.

.. note::

    `CRUD`_ stands for "Create, Read, Update and Delete".

``CRUDController`` extends Symfony's ``AbstractController``, so you have all its
helpers. Extend it to add actions or to change existing ones, and set your
controller with the ``controller`` tag attribute of the admin:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.post:
            class: App\Admin\PostAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Post, controller: App\Controller\Admin\PostAdminController, manager_type: orm, label: 'Post' }

The controller must be a service. In a Symfony application with the default
``config/services.yaml``, every class in ``src/Controller/`` already is one.

Before changing an action, check whether one of these methods does what you
need. ``CRUDController`` calls them after it has checked the access and loaded
the object; if they return a ``Response``, the controller returns it instead
of continuing the action:

* ``preCreate(Request $request, object $object)``: called from ``createAction()``
* ``preEdit(Request $request, object $object)``: called from ``editAction()``
* ``preDelete(Request $request, object $object)``: called from ``deleteAction()``
* ``preShow(Request $request, object $object)``: called from ``showAction()``
* ``preList(Request $request)``: called from ``listAction()``

:doc:`Saving Hooks </reference/saving_hooks>` shows an example.

Field Descriptions
------------------

The admin class defines which fields of the model each page shows. For each
page, the admin builds a list of field descriptions: a
``Vivace\AdminBundle\FieldDescription\FieldDescriptionCollection`` that holds
objects implementing ``Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface``.
Take this ``PostAdmin`` class::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use App\Entity\User;
    use Symfony\Bridge\Doctrine\Form\Type\EntityType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Show\ShowMapper;

    final class PostAdmin extends AbstractAdmin
    {
        // the fields of the create and edit forms
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('title', TextType::class, [
                    'label' => 'Post Title',
                ])
                ->add('author', EntityType::class, [
                    'class' => User::class,
                ])

                // only users who are granted ROLE_ADMIN_MODERATOR see this field
                ->add('privateNotes', null, [], [
                    'role' => 'ROLE_ADMIN_MODERATOR',
                ])

                // without a type, the Form component guesses it
                ->add('body')

                // only for objects that already exist; ifFalse() works as well
                ->ifTrue($this->hasSubject() && null !== $this->getSubject()->getId())
                    ->add('status')
                ->ifEnd()
            ;
        }

        // the filters of the list
        protected function configureDatagridFilters(DatagridMapper $datagrid): void
        {
            $datagrid
                ->add('title')
                ->add('author')
                ->add('privateNotes', null, [], [
                    'role' => 'ROLE_ADMIN_MODERATOR',
                ])
            ;
        }

        // the columns of the list
        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->addIdentifier('title')
                ->add('slug')
                ->add('author')
                ->add('privateNotes', null, [
                    'role' => 'ROLE_ADMIN_MODERATOR',
                ])
            ;
        }

        // the fields of the show page
        protected function configureShowFields(ShowMapper $show): void
        {
            $show
                ->add('id')
                ->add('title')
                ->add('slug')
                ->add('author')
                ->add('privateNotes', null, [
                    'role' => 'ROLE_ADMIN_MODERATOR',
                ])
            ;
        }
    }

From these methods, the admin builds four collections of field descriptions:

* the form: ``title``, ``author``, ``privateNotes``, ``body`` and, for an
  existing post, ``status``;
* the filters: ``title``, ``author`` and ``privateNotes``;
* the list: ``title``, ``slug``, ``author`` and ``privateNotes``;
* the show page: ``id``, ``title``, ``slug``, ``author`` and ``privateNotes``.

The fields with the ``role`` option are left out for users who don't have the
role. The admin asks its security handler for it, so the option has no effect
with ``vivace.admin.security.handler.noop``, which grants everything.

The storage bundle provides the implementation of the field descriptions,
based on the abstract class
``Vivace\AdminBundle\FieldDescription\BaseFieldDescription``. A field
description holds the name, the type, the mapping of the field and its
options; some of them apply to every page, others only to one. In most cases,
you don't handle field descriptions yourself, but they are at the core of the
bundle: options like ``role``, ``template`` or ``label`` are options of the
field description.

Templates
---------

The actions of the ``CRUDController`` render Twig templates. The bundle comes
with templates for every page, and you can replace each of them. Every page
extends one of two base templates:

* ``@VivaceAdmin/standard_layout.html.twig`` for normal requests;
* ``@VivaceAdmin/ajax_layout.html.twig`` for AJAX requests, for example the
  forms the admin opens in a dialog.

The other templates are in these directories of ``@VivaceAdmin``:

``Block``
    The blocks of the dashboard and of the search: the list of admins,
    statistics, previews and search results.
``Breadcrumb``
    The breadcrumbs of a page.
``Button``
    Buttons like "Add new" or "Show" in the action bar of the pages.
``Core``
    The dashboard, the search page, the user block and other parts of the
    layout.
``CRUD``
    The pages of the CRUD actions and the templates of the field types.
``Form``
    The form themes of the forms and the filters.
``Helper``
    The short object description of some form types and the list of form
    errors.
``Menu``
    The template of the menu.
``Pager``
    The pagination of the list.

The :doc:`templates chapter </reference/templates>` explains how to configure
your own templates. If you install the `AdminLTE theme`_, it replaces these
templates with its own.

The Pool
--------

The bundle collects all admin services when the container is built and hands
them to ``Vivace\AdminBundle\Admin\Pool``, the ``vivace.admin.pool`` service.
The pool knows the admins by their code and by their model class and the
groups of the menu. It creates an admin only when a request needs it. Admin
services are not shared: every time you get an admin from the pool, you get a
new instance.

The title, the logo and the options of the configuration are in the
``vivace.admin.configuration`` service
(``Vivace\AdminBundle\VivaceConfiguration``), which templates read through the
Twig variable ``vivace_config``.

.. _`Django admin`: https://docs.djangoproject.com/en/stable/ref/contrib/admin/
.. _`CRUD`: https://en.wikipedia.org/wiki/Create,_read,_update_and_delete
.. _`AdminLTE theme`: https://github.com/vivace-project/adminlte-theme-bundle
