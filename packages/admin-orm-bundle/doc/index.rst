VivaceAdminORMBundle
====================

VivaceAdminORMBundle connects `VivaceAdminBundle`_ to the `Doctrine ORM`_.
VivaceAdminBundle builds the pages of the admin (lists, filters, forms, show
pages, exports), but it does not know how your data is stored. This bundle is
the persistence layer for Doctrine entities: it loads, saves and deletes
entities, turns the filters and the sorting of a list into Doctrine queries,
guesses the type of a field and of a filter from the Doctrine mapping, and reads
the data of an export from the database.

You rarely call its classes yourself. You install it next to VivaceAdminBundle,
register your admins with ``manager_type: orm``, and use its filter classes in
``configureDatagridFilters()``.

Table of Contents
-----------------

* :doc:`Configuration </reference/configuration>` (entity manager, templates of
  the field types, the EntityAudit option)
* :doc:`Filters </reference/filter_field_definition>` (guessed filters, the
  available filter types and their options, custom and callback filters)
* :doc:`Form Fields </reference/form_field_definition>` (associations,
  embedded admins, inline collections, placeholders)
* :doc:`Form Types and Data Transformers </reference/form_types_and_transformers>`
  (the form types of the admin for entities and arrays)
* :doc:`Templates </reference/templates>` (layout, templates of the field
  types, form themes)
* :doc:`Proxy Query </reference/query_proxy>` (the query object of the lists,
  customizing the query of an admin)
* :doc:`Export Data Source </reference/data_source>` (dates and enums in
  exports)
* :doc:`Audit with EntityAudit </reference/audit>` (history of records with
  EntityAudit, removed in 2.0)
* :doc:`Troubleshooting </reference/troubleshootings>` (one-to-many
  associations, ordered collections)
* :doc:`Tutorial: Creating Your First Admin Class </tutorial/creating_your_first_admin_class/introduction>`
  (entities, routes, controllers, admin classes)

Technical Requirements
----------------------

VivaceAdminORMBundle requires the following:

* PHP 8.2 or higher;
* Symfony 7.4, or Symfony 8.1 or higher;
* Doctrine ORM 2.20 (or 3.3 and higher) with DoctrineBundle 2.17 or 3.x;
* VivaceAdminBundle, which Composer installs together with this bundle.

Some features need optional packages:

* ``symfony/uid`` for the filter of UUID and ULID fields (``UidFilter``);
* ``symfony/security-acl`` 3.x for the object ACLs of the admin;
* ``sonata-project/entity-audit-bundle`` 1.x for the
  :doc:`EntityAudit integration </reference/audit>`.

Installation
------------

Run the following command to install the bundle in your application:

.. code-block:: terminal

    $ composer require vivace-project/admin-orm-bundle

The command installs VivaceAdminBundle as well. Set up the admin as described
in the documentation of `VivaceAdminBundle`_ (configuration, routes, security):
this bundle needs no configuration of its own.

If you use `Symfony Flex`_ in your application, the bundles are registered for
you. Otherwise, keep reading.

Manual Configuration for Applications Not Using Symfony Flex
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

Register the bundle after DoctrineBundle and VivaceAdminBundle in the
``config/bundles.php`` file of your application::

    // config/bundles.php
    return [
        // ...
        Doctrine\Bundle\DoctrineBundle\DoctrineBundle::class => ['all' => true],
        Vivace\AdminBundle\VivaceAdminBundle::class => ['all' => true],
        Vivace\AdminORMBundle\VivaceAdminORMBundle::class => ['all' => true],
    ];

VivaceAdminBundle needs further bundles of its own; its documentation lists
them.

Next Steps
----------

An admin uses this bundle when its service has the tag attribute
``manager_type: orm``:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.product:
            class: App\Admin\ProductAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Product, manager_type: orm, label: Products }

The :doc:`tutorial </tutorial/creating_your_first_admin_class/introduction>`
builds the admin of a small blog step by step, and the
:doc:`filters </reference/filter_field_definition>` describe what you can
search for in the lists.

Credits
-------

This documentation is based on the documentation of the Sonata Project's
``sonata-project/doctrine-orm-admin-bundle``, released under the MIT License.

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
.. _`Doctrine ORM`: https://www.doctrine-project.org/projects/orm.html
.. _`Symfony Flex`: https://symfony.com/doc/current/setup/flex.html
