Changing the Services of All Admins
===================================

Every admin works with a set of services: the model manager, the builders of
its views, the route builder, the label strategy and so on (the full list is
in :doc:`/reference/advanced_configuration`). The ``default_admin_services``
option replaces them for all admins, also for the admins of other bundles.
Change them with care: an admin of a bundle may depend on the services it was
written for.

The option takes the service ids. These are the values the bundle uses when
an option is not set (``orm`` stands for the ``manager_type`` of each admin):

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        default_admin_services:
            model_manager:              vivace.admin.manager.orm
            data_source:                vivace.admin.data_source.orm
            field_description_factory:  vivace.admin.field_description_factory.orm
            form_contractor:            vivace.admin.builder.orm_form
            show_builder:               vivace.admin.builder.orm_show
            list_builder:               vivace.admin.builder.orm_list
            datagrid_builder:           vivace.admin.builder.orm_datagrid
            translator:                 translator
            configuration_pool:         vivace.admin.pool
            route_generator:            vivace.admin.route.default_generator
            security_handler:           vivace.admin.security.handler
            menu_factory:               knp_menu.factory
            route_builder:              vivace.admin.route.path_info
            label_translator_strategy:  vivace.admin.label.strategy.native
            # not a service: "default" or "simple"
            pager_type:                 default

Only set the options you want to change. Setting ``model_manager`` or one of
the builders for all admins also overrides the choice that ``manager_type``
makes, so do that only if all your admins use the same storage.

For a single admin, set the service as an attribute of its service tag; the
attribute takes precedence over ``default_admin_services``:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.blog_post:
            class: App\Admin\BlogPostAdmin
            tags:
                - name: vivace.admin
                  model_class: App\Entity\BlogPost
                  manager_type: orm
                  label: Blog posts
                  label_translator_strategy: vivace.admin.label.strategy.underscore
                  route_builder: App\Route\BlogRouteBuilder

.. caution::

    ``pager_type`` works the other way round: if it is set in
    ``default_admin_services``, it takes precedence over the tag attribute.
