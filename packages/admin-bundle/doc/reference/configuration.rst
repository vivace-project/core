Configuration
=============

The bundle is configured under the ``vivace_admin`` key, usually in
``config/packages/vivace_admin.yaml``. Every option has a default, but you
should always set the security handler. The other chapters of this
documentation explain the options of their topic; this page lists all of them.

Security Handler
----------------

The security handler decides which actions a user may perform in the admin:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        security:
            # role based security: ROLE_<ADMIN CODE>_<ACTION>, e.g. ROLE_ADMIN_POST_EDIT
            handler: vivace.admin.security.handler.role

            # or ACL (requires symfony/acl-bundle)
            # handler: vivace.admin.security.handler.acl

            # or no checks: the firewall is the only protection, every admin
            # action is granted to everybody passing it
            # handler: vivace.admin.security.handler.noop

If you don't set the ``handler`` option, the bundle uses
``vivace.admin.security.handler.noop`` and triggers a deprecation notice. The
:doc:`security chapter </reference/security>` describes the handlers.

Full Configuration Reference
----------------------------

These are all options of the bundle with their default values:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        security:
            # the security handler (see above)
            handler: null

            # maps each role to its permissions; the role and the ACL handler
            # each have their own default
            information: []

            # the permissions of the ACL handler on admin classes
            admin_permissions: [CREATE, LIST, DELETE, UNDELETE, EXPORT, OPERATOR, MASTER]

            # sees all groups in the "add new" menu of the navigation bar,
            # whatever their "roles" option says
            role_admin: ROLE_VIVACE_ADMIN

            # may perform every admin action and sees all dashboard, menu and
            # search groups, whatever their configuration says
            role_super_admin: ROLE_SUPER_ADMIN

            # the permissions of the ACL handler on objects
            object_permissions: [VIEW, EDIT, HISTORY, DELETE, UNDELETE, OPERATOR, MASTER, OWNER]

            # the service that lists the users in the ACL editor
            acl_user_manager: null

        # the name in the header and in the title of the browser window
        title: 'Vivace Admin'

        # the logo next to the title, a path below public/
        title_logo: bundles/vivaceadmin/images/logo_title.png

        # shows the search form in the sidebar
        search: true

        global_search:
            # what to do with the result boxes of admins without results: show, fade or hide
            empty_boxes: show

            # the page a search result links to
            admin_route: show

        # the default controller of the admins
        default_controller: vivace.admin.controller.crud

        breadcrumbs:
            # the page the breadcrumbs of a child admin link the parent object to
            child_admin_route: show

        options:
            # lets the browser validate forms with HTML5 before submitting them
            html5_validate: true

            # sorts the groups by name and their admins by label (or code);
            # has no effect when dashboard.groups is configured
            sort_admins: false

            # asks before leaving a page with a changed form
            confirm_exit: true

            # logs debug messages of the admin's JavaScript to the console
            js_debug: false

            # the AdminLTE skin: skin-black, skin-black-light, skin-blue, skin-blue-light,
            # skin-green, skin-green-light, skin-purple, skin-purple-light, skin-red,
            # skin-red-light, skin-yellow or skin-yellow-light; null loads no skin
            # stylesheet, e.g. when a theme brings its own styles
            skin: skin-black

            # enhances select fields with Select2
            use_select2: true

            # enhances checkboxes and radio buttons with iCheck
            use_icheck: true

            # checks the HTML of each page with Bootlint
            use_bootlint: false

            # keeps the form buttons and the navigation bar visible while scrolling
            use_stickyforms: true

            # the number of page links of the pager; null uses the setting of
            # each admin (25 by default)
            pager_links: null

            # the layout of forms: standard or horizontal
            form_type: standard

            # the page the identifier fields of a list link to
            default_admin_route: show

            # the group of admins whose service tag has no "group"
            default_group: default

            # the translation domain of admins whose service tag has none
            # (null means "messages" for admins and "VivaceAdminBundle" for groups)
            default_translation_domain: null

            # the icon of groups that have none
            default_icon: 'fas fa-folder'

            # the CSS classes an icon may start with; replace the list to use another
            # icon set, e.g. [bi] for Bootstrap Icons (the default icons of the bundle
            # are Font Awesome icons)
            icon_prefixes: [fa, fas, far, fab, fal, fad]

            # the number of groups per column in the "add new" menu of the navigation bar
            dropdown_number_groups_per_colums: 2

            # what the logo in the header shows: text, icon or all
            logo_content: all

            # what the action buttons of the list rows show: text, icon or all
            list_action_button_content: all

            # enables optimistic locking in forms, if the model manager supports it
            lock_protection: false

            # the image of objects without one in the mosaic view of lists
            mosaic_background: bundles/vivaceadmin/images/default_mosaic_image.png

        dashboard:
            groups:
                # Prototype
                id:
                    label: ~
                    translation_domain: ~
                    icon: ~

                    # shows the group as a single menu item, without a submenu
                    on_top: false

                    # keeps the group open in the menu
                    keep_open: false

                    # the id of a KnpMenu provider that builds the items
                    provider: ~

                    items:
                        # Prototype: an admin code, or a route
                        -
                            admin: ~
                            label: ~
                            route: ~
                            # the icon of the menu item: CSS classes (e.g. "fas fa-edit") or HTML
                            icon: ~
                            roles: []
                            route_params: []
                            # generates an absolute URL
                            route_absolute: false

                    # only users with one of these roles see the group
                    roles: []

            blocks:
                # Prototype
                -
                    type: ~
                    roles: []
                    settings:
                        # Prototype
                        id: ~
                    # top, left, center, right or bottom
                    position: right
                    class: col-md-4

        # the services of all admins, instead of those of the storage bundle
        # (each one can also be set per admin with a tag attribute of the same name)
        default_admin_services:
            model_manager: null
            data_source: null
            field_description_factory: null
            form_contractor: null
            show_builder: null
            list_builder: null
            datagrid_builder: null
            translator: null
            configuration_pool: null
            route_generator: null
            security_handler: null
            menu_factory: null
            route_builder: null
            label_translator_strategy: null
            pager_type: null

        templates:
            user_block: '@VivaceAdmin/Core/user_block.html.twig'
            add_block: '@VivaceAdmin/Core/add_block.html.twig'
            layout: '@VivaceAdmin/standard_layout.html.twig'
            ajax: '@VivaceAdmin/ajax_layout.html.twig'
            dashboard: '@VivaceAdmin/Core/dashboard.html.twig'
            search: '@VivaceAdmin/Core/search.html.twig'
            list: '@VivaceAdmin/CRUD/list.html.twig'
            filter: '@VivaceAdmin/Form/filter_admin_fields.html.twig'
            show: '@VivaceAdmin/CRUD/show.html.twig'
            show_compare: '@VivaceAdmin/CRUD/show_compare.html.twig'
            edit: '@VivaceAdmin/CRUD/edit.html.twig'
            preview: '@VivaceAdmin/CRUD/preview.html.twig'
            history: '@VivaceAdmin/CRUD/history.html.twig'
            acl: '@VivaceAdmin/CRUD/acl.html.twig'
            history_revision_timestamp: '@VivaceAdmin/CRUD/history_revision_timestamp.html.twig'
            action: '@VivaceAdmin/CRUD/action.html.twig'
            select: '@VivaceAdmin/CRUD/list__select.html.twig'
            list_block: '@VivaceAdmin/Block/block_admin_list.html.twig'
            search_result_block: '@VivaceAdmin/Block/block_search_result.html.twig'
            short_object_description: '@VivaceAdmin/Helper/short-object-description.html.twig'
            delete: '@VivaceAdmin/CRUD/delete.html.twig'
            batch: '@VivaceAdmin/CRUD/list__batch.html.twig'
            batch_confirmation: '@VivaceAdmin/CRUD/batch_confirmation.html.twig'
            inner_list_row: '@VivaceAdmin/CRUD/list_inner_row.html.twig'
            outer_list_rows_mosaic: '@VivaceAdmin/CRUD/list_outer_rows_mosaic.html.twig'
            outer_list_rows_list: '@VivaceAdmin/CRUD/list_outer_rows_list.html.twig'
            outer_list_rows_tree: '@VivaceAdmin/CRUD/list_outer_rows_tree.html.twig'
            base_list_field: '@VivaceAdmin/CRUD/base_list_field.html.twig'
            pager_links: '@VivaceAdmin/Pager/links.html.twig'
            pager_results: '@VivaceAdmin/Pager/results.html.twig'
            tab_menu_template: '@VivaceAdmin/Core/tab_menu_template.html.twig'
            knp_menu_template: '@VivaceAdmin/Menu/vivace_menu.html.twig'
            action_create: '@VivaceAdmin/CRUD/dashboard__action_create.html.twig'
            button_acl: '@VivaceAdmin/Button/acl_button.html.twig'
            button_create: '@VivaceAdmin/Button/create_button.html.twig'
            button_edit: '@VivaceAdmin/Button/edit_button.html.twig'
            button_history: '@VivaceAdmin/Button/history_button.html.twig'
            button_list: '@VivaceAdmin/Button/list_button.html.twig'
            button_show: '@VivaceAdmin/Button/show_button.html.twig'
            # form themes added to the forms and the filters of all admins
            form_theme: []
            filter_theme: []

        # Each asset is a path below public/, or a {path, package_name} pair to
        # use another asset package than "vivace_admin".
        assets:
            stylesheets:
                - bundles/vivaceadmin/app.css
                - bundles/vivaceform/app.css
            # added to the list above
            extra_stylesheets: []
            # removed from the list above
            remove_stylesheets: []

            javascripts:
                - bundles/vivaceadmin/app.js
                - bundles/vivaceform/app.js
            # added to the list above
            extra_javascripts: []
            # removed from the list above
            remove_javascripts: []

        # admin extensions and the admins they apply to
        extensions:
            # Prototype: the service id of the extension
            id:
                global: false
                admins: []
                excludes: []
                implements: []
                extends: []
                instanceof: []
                uses: []
                admin_implements: []
                admin_extends: []
                admin_instanceof: []
                admin_uses: []
                # the higher the priority, the earlier the extension runs
                priority: 0

        # keeps the filters of each list in a persister
        persist_filters: false
        filter_persister: vivace.admin.filter_persister.session

        # shows the button of the mosaic view in all lists
        show_mosaic_button: true

The following chapters explain the options in detail:

* ``security``: :doc:`Security </reference/security>`
* ``global_search`` and ``search``: :doc:`Search </reference/search>`
* ``dashboard``: :doc:`Dashboard </reference/dashboard>`
* ``breadcrumbs``: :doc:`Breadcrumbs </reference/breadcrumbs>`
* ``templates``: :doc:`Templates </reference/templates>`
* ``extensions``: :doc:`Extensions </reference/extensions>`
* ``default_admin_services`` and ``default_controller``:
  :doc:`Advanced Configuration </reference/advanced_configuration>`
* ``persist_filters`` and ``filter_persister``:
  :doc:`Persisting Filters </cookbook/recipe_persisting_filters>`
* ``options.lock_protection``: :doc:`Lock Protection </cookbook/recipe_lock_protection>`
* ``options.use_select2``, ``options.use_icheck`` and ``options.use_bootlint``:
  :doc:`Select2 </cookbook/recipe_select2>`, :doc:`iCheck </cookbook/recipe_icheck>`
  and :doc:`Bootlint </cookbook/recipe_bootlint>`

.. note::

    The options ``options.default_label_catalogue``,
    ``dashboard.groups.*.label_catalogue`` and ``dashboard.groups.*.item_adds``
    still exist so that older configurations keep working, but they are
    deprecated and not listed above. Use ``options.default_translation_domain`` and
    ``dashboard.groups.*.translation_domain`` instead.
