The Sidebar Menu
================

The menu in the sidebar is a `KnpMenu`_ menu. The admin builds it from the
menu groups: the groups of the ``dashboard.groups`` configuration, and the
groups named in the ``group`` attribute of the admins' service tags (see
:doc:`/reference/dashboard`). An item of a group can be an admin, a route of
your application or a whole menu of a menu provider.

Links to Your Own Pages
-----------------------

A group can contain links to routes of your application next to the admins.
Given a controller with two routes::

    // src/Controller/BlogController.php
    namespace App\Controller;

    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\Routing\Attribute\Route;

    final class BlogController extends AbstractController
    {
        #[Route('/admin/blog', name: 'app_blog_home')]
        public function home(): Response
        {
            // ...
        }

        #[Route('/admin/blog/article/{articleId}', name: 'app_blog_article')]
        public function article(string $articleId): Response
        {
            // ...
        }
    }

add them to a group with ``route`` and ``label``; ``route_params`` holds the
parameters of the route, and ``route_absolute: true`` generates an absolute
URL:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            groups:
                news:
                    label: News
                    icon: 'fas fa-newspaper'
                    items:
                        - admin.post
                        - route: app_blog_home
                          label: Blog
                        - route: app_blog_article
                          route_params: { articleId: 3 }
                          label: Featured article

An item that is a string is the code of an admin; ``admin: admin.post`` is the
same. An admin item shows only to users who may list its objects.

Roles
~~~~~

A group with ``roles`` shows only to users who have one of them or the super
admin role. A route item with ``roles`` shows only to users who have one of
its roles and, if the group has roles, one of those as well:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            groups:
                news:
                    label: News
                    roles: [ROLE_EDITOR, ROLE_SUPER_ADMIN]
                    items:
                        - admin.post
                        - route: app_blog_home
                          label: Blog
                          roles: [ROLE_BLOGGER]

Icons
~~~~~

Groups and items can have an icon: CSS classes that start with a Font Awesome
prefix (``fas fa-pen``), or HTML (``<i class="fas fa-pen"></i>``). An item
without an icon gets the default icon of the menu:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            groups:
                news:
                    icon: 'fas fa-newspaper'
                    items:
                        - admin: admin.post
                          icon: 'fas fa-pen'
                        - route: app_blog_home
                          label: Blog
                          icon: 'fas fa-blog'

For an admin that joins its group through its service tag, the tag attribute
``item_icon`` sets the icon of its item; the attribute ``icon`` is the icon of
the group:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.post:
            class: App\Admin\PostAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Post, manager_type: orm, group: news, label: Posts, icon: 'fas fa-newspaper', item_icon: 'fas fa-pen' }

Icons of another icon set need its CSS class prefixes in the option
``options.icon_prefixes`` (see :doc:`/reference/configuration`).

The Template
~~~~~~~~~~~~

The menu is rendered with ``@VivaceAdmin/Menu/vivace_menu.html.twig``.
Replace it with a template of your own, which usually extends it:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            knp_menu_template: admin/menu.html.twig

A Group From a Menu Provider
----------------------------

When the items of a group depend on more than the roles, for example on
data, let a KnpMenu menu build the whole group. Set the name of the menu as
``provider`` of the group; a group with a provider has neither ``items`` nor
``label``:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            groups:
                reports:
                    provider: app_reports
                    icon: 'fas fa-chart-line'

The menu can come from a menu builder service, registered with the tag
``knp_menu.menu_builder`` of KnpMenuBundle. Its method receives the options
``name``, the name of the group, and ``group``, its configuration::

    // src/Menu/ReportMenuBuilder.php
    namespace App\Menu;

    use Knp\Menu\FactoryInterface;
    use Knp\Menu\ItemInterface;
    use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

    #[AutoconfigureTag('knp_menu.menu_builder', ['method' => 'createMenu', 'alias' => 'app_reports'])]
    final class ReportMenuBuilder
    {
        public function __construct(
            private FactoryInterface $factory,
        ) {
        }

        /**
         * @param array<string, mixed> $options
         */
        public function createMenu(array $options): ItemInterface
        {
            $menu = $this->factory->createItem($options['name'], ['label' => 'Reports']);

            $menu->addChild('sales', ['label' => 'Sales', 'route' => 'app_report_sales']);
            $menu->addChild('stock', ['label' => 'Stock', 'route' => 'app_report_stock']);

            return $menu;
        }
    }

A menu registered with the tag ``knp_menu.menu`` and its ``alias``, or any
other KnpMenu menu provider, works the same way. See the
`KnpMenuBundle documentation`_ for the ways to create menus.

Changing the Menu With an Event
-------------------------------

After the menu is built, the admin dispatches the event
``vivace.admin.event.configure.menu.sidebar`` (``ConfigureMenuEvent::SIDEBAR``).
A listener can add, change or remove items anywhere in the menu::

    // src/EventListener/SidebarMenuListener.php
    namespace App\EventListener;

    use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
    use Vivace\AdminBundle\Event\ConfigureMenuEvent;

    #[AsEventListener(event: ConfigureMenuEvent::SIDEBAR)]
    final class SidebarMenuListener
    {
        public function __invoke(ConfigureMenuEvent $event): void
        {
            $event->getMenu()
                ->addChild('reports', [
                    'label' => 'Daily and monthly reports',
                    'route' => 'app_reports_index',
                ])
                ->setExtras([
                    // CSS classes or HTML, as for the groups
                    'icon' => 'fas fa-chart-bar',
                    'translation_domain' => 'messages',
                ]);
        }
    }

``getMenu()`` returns the root of the menu; its children are the groups,
named like the keys of the configuration (``$event->getMenu()->getChild('news')``).
See `Using events to allow a menu to be extended`_ for more about menu
events.

Hiding Items
------------

An admin with the tag attribute ``show_in_dashboard: false`` appears neither
in the menu nor on the dashboard. This suits admins that are only used inside
the forms of other admins, or child admins:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.order_item:
            class: App\Admin\OrderItemAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\OrderItem, manager_type: orm, label: Order items, show_in_dashboard: false }

A group with ``items`` in the configuration shows exactly these items; admins
of the group that are not in the list are left out.

Keeping a Group Open
--------------------

A group with ``keep_open: true`` is always open; the user cannot close it:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            groups:
                content:
                    label: Content
                    icon: 'fas fa-image'
                    keep_open: true
                    items:
                        - admin.media
                        - admin.gallery

An Item Without a Group
-----------------------

A group with ``on_top: true`` shows its item at the top level of the menu,
without a group to open. Such a group can have only one item; with more, the
admin stops with the error ``You can't use "on_top" option with multiple same
name groups.``:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            groups:
                orders:
                    on_top: true
                    icon: 'fas fa-receipt'
                    items:
                        - admin.order

The tag attribute ``on_top: true`` does the same for the group of an admin.

.. note::

    The admin's own layout shows two levels: groups and their items.
    ``vivace-project/adminlte-theme-bundle`` renders deeper menus as well, for
    example a group that a menu listener moved into another group.

.. _`KnpMenu`: https://github.com/KnpLabs/KnpMenu
.. _`KnpMenuBundle documentation`: https://symfony.com/bundles/KnpMenuBundle/current/index.html
.. _`Using events to allow a menu to be extended`: https://symfony.com/bundles/KnpMenuBundle/current/events.html
