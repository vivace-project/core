Breadcrumbs
===========

Every page of an admin shows a breadcrumb: a link to the dashboard, a link to
the list of the admin and the current object or action. The layout uses the
same items twice: as links in the header bar and as text in the ``<title>`` of
the page.

How the Breadcrumbs Are Built
-----------------------------

The ``vivace.admin.breadcrumbs_builder`` service (``Vivace\AdminBundle\Admin\BreadcrumbsBuilderInterface``
for autowiring) computes the items for an admin and an action:

#. the dashboard (the label ``link_breadcrumb_dashboard`` of the
   ``VivaceAdminBundle`` domain, a home icon);
#. the list of the admin, as a link if the admin has a ``list`` route and the
   user may list;
#. on a page of a :doc:`child admin <child_admin>`, the parent object, then
   the list of the child admin;
#. the current object (its :doc:`string representation <troubleshooting>`)
   on pages of an object, or the action, for example on the create page; on
   the list page, the list item itself is the last one.

The labels of the list and of the actions are built from the short class name
of the model and the action, for example ``Product_list`` or
``Product_create``, passed through the label translator strategy of the admin
with the context ``breadcrumb`` and the type ``link`` and translated in the
translation domain of the admin. With the default strategy they read "Product
List" and "Product Create"; with the underscore strategy they become the
translation keys ``breadcrumb.link_product_list`` and
``breadcrumb.link_product_create`` (see :doc:`translation`).

The layout renders the breadcrumbs with two Twig functions, which you can use
in your own templates as well:

.. code-block:: html+twig

    {# templates/admin/layout.html.twig #}
    {# the breadcrumb as links #}
    {{ render_breadcrumbs(admin, action) }}

    {# the breadcrumb as text, for the <title> of the page #}
    {{ render_breadcrumbs_for_title(admin, action) }}

They render the templates ``@VivaceAdmin/Breadcrumb/breadcrumb.html.twig`` and
``@VivaceAdmin/Breadcrumb/breadcrumb_title.html.twig``, which you can override
in ``templates/bundles/VivaceAdminBundle/Breadcrumb/`` like any template of a
bundle.

In PHP, inject the builder and ask it for the items, which are KnpMenu items::

    // src/Controller/ReportController.php
    namespace App\Controller;

    use Symfony\Component\HttpFoundation\Response;
    use Vivace\AdminBundle\Admin\BreadcrumbsBuilderInterface;
    use Vivace\AdminBundle\Admin\Pool;

    final class ReportController
    {
        public function __construct(
            private BreadcrumbsBuilderInterface $breadcrumbsBuilder,
            private Pool $pool,
        ) {
        }

        public function index(): Response
        {
            $admin = $this->pool->getAdminByAdminCode('admin.order');
            $items = $this->breadcrumbsBuilder->getBreadcrumbs($admin, 'list');

            // ...
        }
    }

Linking to the Parent Object
----------------------------

In a child admin, the parent object links to its ``show`` page by default.
Choose another route of the parent admin, for example its edit page, with the
``child_admin_route`` option:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        breadcrumbs:
            child_admin_route: edit

The parent object is shown without a link if the parent admin has no such
route or the user may not access it.

.. note::

    The optional ``vivace-project/adminlte-theme-bundle`` shows the
    breadcrumb right of the page title by default. Its option
    ``layout.breadcrumb: header`` puts it into the header bar, as the admin's
    own layout does.
