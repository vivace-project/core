Dashboard
=========

The dashboard is the start page of the admin. By default, it lists your admins
grouped as in the menu, each with a button to its list and one to create a new
object. You can arrange these groups, add blocks of statistics and previews,
and add blocks of your own.

The dashboard has the route ``vivace_admin_dashboard`` (``/admin/dashboard``
with the routing of the :doc:`installation </getting_started/installation>`);
``/admin`` redirects to it. The ``Vivace\AdminBundle\Action\DashboardAction``
controller renders the ``dashboard`` template, which you can replace:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            dashboard: '@VivaceAdmin/Core/dashboard.html.twig'

Like most templates of the admin, it extends the layout of the admin; see
:doc:`/reference/templates`.

Blocks
------

The dashboard consists of blocks of `vivace-project/block-bundle`_. A block is
a service that renders a part of a page with its own settings. Without any
configuration, the dashboard has one block: the admin list.

The Admin List Block
~~~~~~~~~~~~~~~~~~~~

The ``vivace.admin.block.admin_list`` block
(``Vivace\AdminBundle\Block\AdminListBlockService``) shows the groups of
admins, each in a box, and for each admin its label and its dashboard actions.
It renders the ``list_block`` template,
``@VivaceAdmin/Block/block_admin_list.html.twig`` by default. An admin appears
only when the user may see its list, and a group only when it has at least one
such admin.

Its ``groups`` setting limits the block to some groups (see `Several Admin
List Blocks`_).

Grouping the Admins
-------------------

Admins are grouped in the menu and on the dashboard. You put an admin in a
group with the attributes of its tag, or you define the groups in the
configuration of the bundle.

Groups in the Tags of the Admins
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

The ``group`` attribute of the ``vivace.admin`` tag names the group of the
admin; without it, the admin belongs to the group of the
``options.default_group`` option (``default``). The group name is also its
label. It is translated in the domain of the ``translation_domain`` attribute
of the first admin of the group or, without it, in the domain of the
``options.default_translation_domain`` option (``VivaceAdminBundle`` when the
option is not set):

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.order:
            class: App\Admin\OrderAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Order, manager_type: orm, group: Sales, label: Orders }

        admin.customer:
            class: App\Admin\CustomerAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Customer, manager_type: orm, group: Sales, label: Customers }

With translation keys instead of texts, the labels follow the language of the
user:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.order:
            class: App\Admin\OrderAdmin
            tags:
                - name: vivace.admin
                  model_class: App\Entity\Order
                  manager_type: orm
                  group: app.admin.group.sales
                  label: app.admin.model.order
                  translation_domain: admin

These attributes of the tag concern the group and the place of the admin in
it:

``group``
    The name of the group. It can be a container parameter
    (``'%app.admin.group_sales%'``).

``icon``
    The icon of the group in the menu, as CSS classes (default: the
    ``options.default_icon`` option, ``fas fa-folder``). The first admin of a
    group decides.

``item_icon``
    The icon of the admin itself in the menu.

``priority``
    An integer, ``0`` by default. Admins with a higher priority come first in
    their group, and groups are ordered by the highest priority of their
    admins. The ``sort_admins`` option and the ``items`` of the configured
    groups (see below) replace this order.

``on_top``
    ``true`` shows the group in the menu as a single entry instead of a
    submenu. Only possible for a group with one admin.

``keep_open``
    ``true`` keeps the submenu of the group open. The last admin of the group
    decides, so a group with several admins is better configured in one place
    (see below).

``show_in_dashboard``
    ``false`` leaves the admin out of every group: it appears neither on the
    dashboard nor in the menu. Use it for admins that are only embedded in the
    forms of other admins or used as child admins.

Without the ``priority`` attribute, groups and admins keep the order in which
the services are defined. The ``sort_admins`` option orders the groups by
their name and the admins of each group by their label instead, as long as the
groups are not defined in the configuration:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            sort_admins: true

Groups in the Configuration
~~~~~~~~~~~~~~~~~~~~~~~~~~~

The ``dashboard.groups`` option defines the groups in one place. Once it is
set, the dashboard and the menu show only the groups it lists, in its order;
the groups that exist only in the tags of the admins are left out.

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            groups:
                # the name used in the "group" attribute of the tags
                sales:
                    label: Sales
                    icon: 'fas fa-cart-shopping'
                catalog:
                    label: Catalog
                    icon: 'fas fa-cube'
                system:
                    label: System
                    icon: 'fas fa-sliders'
                    # only these admins, in this order
                    items:
                        - admin.user
                        - admin.audit_log
                    # only for these roles
                    roles: [ROLE_SUPER_ADMIN, ROLE_IT]

Each group takes these options; when you leave one out, the value from the
tags of its admins applies:

``label``
    The label of the group, translated in its ``translation_domain``.

``translation_domain``
    The translation domain of the label; ``false`` shows the label as it is.

``icon``
    The icon of the group in the menu, as CSS classes or HTML.

``items``
    The admins of the group, by their code, in this order. Without
    ``items``, the group contains the admins whose tag names it, ordered by
    their ``priority``. With ``items``, it contains only the listed admins,
    whatever their tag says. A listed admin keeps the ``item_icon`` of its
    tag in the menu; to give it another icon, write the item as
    ``{ admin: admin.order, icon: 'fas fa-receipt' }``.

``roles``
    Only users with one of these roles see the group, on the dashboard and in
    the menu. Users with the role of the ``security.role_super_admin`` option
    always see it.

``on_top``, ``keep_open``
    As the tag attributes of the same name.

``provider``
    The name of a KnpMenu provider that builds the submenu of the group
    instead of its admins. It can't be combined with ``label`` and ``items``.

An item can also be a link to a route of your application instead of an
admin. Such items only appear in the menu, not in the admin list block:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            groups:
                sales:
                    items:
                        - admin.order
                        - admin.customer
                        - route: app_sales_report
                          label: Sales report
                          icon: 'fas fa-chart-line'
                          route_params: { period: month }
                          roles: [ROLE_SALES_MANAGER]

Its options are ``route`` and ``label`` (both required), ``route_params``,
``route_absolute`` (``true`` for an absolute URL), ``icon`` and ``roles``.

Adding Blocks
-------------

The ``dashboard.blocks`` option lists the blocks of the dashboard. It replaces
the default list, so add the admin list block yourself if you want to keep
it:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            blocks:
                - type: vivace.admin.block.admin_list
                  position: left

                - type: vivace.block.service.text
                  position: right
                  settings:
                      content: >
                          <h2>Welcome</h2>
                          <p>Orders received before 2 pm ship the same day.</p>

                - type: App\Block\RevenueBlockService
                  position: right
                  roles: [ROLE_SALES, ROLE_ACCOUNTING]

Each block takes these options:

``type``
    The service id of the block.

``settings``
    The settings of the block. Each block defines its own; see the block
    service or its documentation.

``position``
    Where the block appears: ``top``, ``left``, ``center``, ``right`` (the
    default) or ``bottom``.

``class``
    The CSS classes of the column around a block at the ``top`` or the
    ``bottom`` (default ``col-md-4``).

``roles``
    Only users who are granted at least one of these roles see the block.

The Layout
~~~~~~~~~~

The blocks are arranged in three rows:

.. code-block:: text

    TOP      TOP      TOP

    LEFT     CENTER   RIGHT
    LEFT     CENTER   RIGHT

    BOTTOM   BOTTOM   BOTTOM

The middle row has three columns of the same width. Without a block in the
center, the left and the right column take half of the width each; with
blocks only in the center, the center column takes the full width. Blocks the
user may not see don't count. In the ``top`` and ``bottom`` rows,
the ``class`` option sets the width of each block, so several blocks fit side
by side:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            blocks:
                - type: vivace.admin.block.admin_list
                  position: top
                  class: col-md-6

.. note::

    The widths are Bootstrap grid classes. The default layout of the admin
    uses Bootstrap 3 (``col-md-4``, ``col-lg-3 col-xs-6``);
    `vivace-project/adminlte-theme-bundle`_ uses Bootstrap 5
    (``col-12 col-sm-6 col-xl-3``).

Several Admin List Blocks
~~~~~~~~~~~~~~~~~~~~~~~~~

A block can appear several times with different settings. With its
``groups`` setting, each admin list block shows only some groups:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            blocks:
                - type: vivace.admin.block.admin_list
                  position: left
                  settings:
                      groups: [sales]
                - type: vivace.admin.block.admin_list
                  position: right
                  settings:
                      groups: [catalog, system]

The Statistics Block
~~~~~~~~~~~~~~~~~~~~

The ``vivace.admin.block.stats`` block shows the number of objects of an admin
that match some filters, with a link to the list with these filters:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            blocks:
                - type: vivace.admin.block.stats
                  position: top
                  class: 'col-lg-3 col-xs-6'
                  roles: [ROLE_SALES]
                  settings:
                      code: admin.order
                      text: Open orders
                      icon: 'fas fa-receipt'
                      color: bg-yellow
                      filters:
                          status: { value: [pending, paid] }

Its settings:

``code``
    The code of the admin to count (its service id, unless the tag sets a
    ``code``).

``filters``
    The filter values, as in the URL of the list: the name of the filter with
    a ``value`` and, optionally, a ``type`` (see
    :doc:`/reference/action_list`).

``text``
    The text below the number (default ``Statistics``), translated in the
    ``translation_domain`` setting or, by default, in the translation domain
    of the admin. The parameter ``%count%`` holds the number.

``icon``
    The icon, as CSS classes (default ``fas fa-chart-line``).

``color``
    The CSS class of the background (default ``bg-aqua``). The default layout
    has the AdminLTE 2 colors ``bg-aqua``, ``bg-green``, ``bg-yellow`` and
    ``bg-red``; the AdminLTE theme maps them to its own colors.

``template``
    The template of the block (default
    ``@VivaceAdmin/Block/block_stats.html.twig``).

.. caution::

    The statistics block shows the number to everyone who sees the dashboard,
    whatever their access to the admin. Use the ``roles`` option of the block
    for the users who may see the list.

To use the number in the text, give a translation key as ``text`` (for
example ``text: stats.open_orders``) and translate it with a plural form, here
in the ICU message format:

.. code-block:: yaml

    # translations/messages+intl-icu.en.yaml
    stats.open_orders: '{count, plural, =0 {no open orders} one {open order} other {open orders}}'

The Preview Block
~~~~~~~~~~~~~~~~~

The ``vivace.admin.block.admin_preview`` block shows the first rows of the list
of an admin, with a button to the whole list. It uses the columns of the list,
without the actions column. The block checks that the user may see the list
of the admin and fails for other users, so give the block the ``roles`` of
the users who may:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            blocks:
                - type: vivace.admin.block.admin_preview
                  position: left
                  roles: [ROLE_SALES]
                  settings:
                      code: admin.order
                      text: Latest orders
                      icon: 'fas fa-receipt'
                      limit: 6
                      filters:
                          status: { value: [pending] }
                          _sort_by: orderDate
                          _sort_order: DESC

Its settings:

``code``
    The code of the admin.

``limit``
    The number of rows (default 10).

``filters``
    The filter values, as for the statistics block. ``_sort_by`` and
    ``_sort_order`` set the sort order; without them, the default sort order
    of the admin applies. ``_sort_by`` must be a column of the list of the
    admin or its default sort field, as in the list (see
    :doc:`/reference/action_list`); the block ignores any other field.

``text``
    The title of the block (default ``Preview``), translated in the
    translation domain of the admin.

``icon``
    The icon in front of the title, as CSS classes.

``remove_list_fields``
    The columns of the list to leave out (default: the actions column).

``template``
    The template of the block (default
    ``@VivaceAdmin/Block/block_admin_preview.html.twig``).

Blocks of Your Own
~~~~~~~~~~~~~~~~~~

A block of your own extends ``Vivace\BlockBundle\Block\Service\AbstractBlockService``
and has the ``vivace.block`` tag. With autoconfiguration, the
``AutoconfigureTag`` attribute adds the tag, and the class name becomes the
``type`` of the block in the dashboard configuration::

    // src/Block/RevenueBlockService.php
    namespace App\Block;

    use App\Repository\OrderRepository;
    use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\OptionsResolver\OptionsResolver;
    use Twig\Environment;
    use Vivace\BlockBundle\Block\BlockContextInterface;
    use Vivace\BlockBundle\Block\Service\AbstractBlockService;

    #[AutoconfigureTag('vivace.block')]
    final class RevenueBlockService extends AbstractBlockService
    {
        public function __construct(
            Environment $twig,
            private readonly OrderRepository $orders,
        ) {
            parent::__construct($twig);
        }

        public function configureSettings(OptionsResolver $resolver): void
        {
            $resolver->setDefaults([
                'days' => 30,
                'template' => 'block/revenue.html.twig',
            ]);
        }

        public function execute(BlockContextInterface $blockContext, ?Response $response = null): Response
        {
            $days = $blockContext->getSetting('days');

            return $this->renderResponse($blockContext->getTemplate(), [
                'block' => $blockContext->getBlock(),
                'settings' => $blockContext->getSettings(),
                'revenue' => $this->orders->revenueSince(new \DateTimeImmutable(\sprintf('-%d days', $days))),
            ], $response);
        }
    }

.. code-block:: html+twig

    {# templates/block/revenue.html.twig #}
    {% extends vivace_block.templates.block_base %}

    {% block block %}
        <div class="box">
            <div class="box-header"><h3 class="box-title">{{ 'Revenue'|trans }}</h3></div>
            <div class="box-body">CHF {{ revenue|number_format(2, '.', "'") }}</div>
        </div>
    {% endblock %}

See the documentation of `vivace-project/block-bundle`_ for the block services
it ships (text, RSS, template, menu and others) and for everything else about
blocks.

Dashboard Actions
-----------------

Each admin in the admin list block shows its dashboard actions: ``create``
(when the admin has the route and the user may create) and ``list`` (likewise
for the list). The ``configureDashboardActions()`` method of the admin changes
them. An action has a ``label``, a ``url`` and an ``icon`` (CSS classes), and
optionally a ``translation_domain`` (default ``VivaceAdminBundle``) and a
``template`` (default ``@VivaceAdmin/CRUD/dashboard__action.html.twig``)::

    // src/Admin/ProductAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;

    final class ProductAdmin extends AbstractAdmin
    {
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

            // no "create" button on the dashboard
            unset($actions['create']);

            return $actions;
        }
    }

The ``import`` route and its access are your own (see
:doc:`/reference/routing` and :doc:`/reference/security`).

.. caution::

    Removing an action from the dashboard only removes the button. The page
    stays reachable through its URL; remove its route or deny the access to
    it with the :doc:`security handler </reference/security>`.

Admin extensions change the dashboard actions of several admins with their own
``configureDashboardActions()`` method (see :doc:`/reference/extensions`).

.. _`vivace-project/block-bundle`: https://github.com/vivace-project/block-bundle
.. _`vivace-project/adminlte-theme-bundle`: https://github.com/vivace-project/adminlte-theme-bundle
