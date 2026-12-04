Persisting Filters
==================

By default, the filters of a list apply only as long as they are in the URL:
a user who leaves the list and comes back through the menu sees it without
filters. With persisted filters, the admin stores the filters, the sort order
and the page of each list and applies them again when the user comes back.

Enabling Persisted Filters
--------------------------

Persisted filters are off by default. Turn them on for all admins:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        persist_filters: true

The filters are stored in the session, by the filter persister
``vivace.admin.filter_persister.session``
(``Vivace\AdminBundle\Filter\Persister\SessionFilterPersister``). The reset
button of the filters clears them.

A Filter Persister of Your Own
------------------------------

To store the filters elsewhere, for example in the database so they survive
the session, write a class that implements
``Vivace\AdminBundle\Filter\Persister\FilterPersisterInterface``: ``get()``,
``set()`` and ``reset()`` of the filters of an admin code. Register it as a
service and use it for all admins:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        persist_filters: true
        filter_persister: App\Filter\DatabaseFilterPersister

or for one admin, with the ``filter_persister`` attribute of its service tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.user:
            class: App\Admin\UserAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\User, manager_type: orm, label: Users, persist_filters: true, filter_persister: App\Filter\DatabaseFilterPersister }

Per Admin
---------

``persist_filters`` and ``filter_persister`` work in the configuration and as
tag attributes; the tag attribute wins. So you can turn persisted filters on
for all admins and off for some:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.log_entry:
            class: App\Admin\LogEntryAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\LogEntry, manager_type: orm, label: Log, persist_filters: false }

or the other way round, with ``persist_filters: true`` on single admins only.
