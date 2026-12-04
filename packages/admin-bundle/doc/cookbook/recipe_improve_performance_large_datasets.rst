Large Datasets
==============

If a table holds hundreds of thousands of records, some queries of the admin
become slow. These settings help.

The Simple Pager
----------------

The default pager counts all records that match the filters, so it can show
the number of results and a link to every page. Counting millions of records
can take longer than loading a page of them. The simple pager does not count:
it loads one record more than a page holds, to know whether there is a next
page. The list then shows the number of results as a minimum and the number of
pages as unknown.

Choose it for an admin with the ``pager_type`` attribute of its service tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.log_entry:
            class: App\Admin\LogEntryAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\LogEntry, manager_type: orm, group: system, label: Log, pager_type: simple }

or for all admins with ``default_admin_services``:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        default_admin_services:
            pager_type: simple

.. caution::

    The ``pager_type`` of ``default_admin_services`` takes precedence over the
    tag attribute. If you set it there, you cannot switch single admins back
    to the default pager with their tags.

With the simple pager, the admin uses the template
``@VivaceAdmin/Pager/simple_pager_results.html.twig`` for the
``pager_results`` template, unless the admin sets another one.

Sorting and Filters
-------------------

Sorting and filtering need indexes on the columns they use. Give the columns
that the list sorts by default (see ``configureDefaultSortValues()`` in
:doc:`/reference/action_list`) and the columns of frequent filters an index
in the mapping of the entity::

    // src/Entity/LogEntry.php
    #[ORM\Entity]
    #[ORM\Index(columns: ['created_at'])]
    class LogEntry
    {
        // ...
    }

Filters that search with ``LIKE '%...%'``, as the string filters do by
default, cannot use an index.
