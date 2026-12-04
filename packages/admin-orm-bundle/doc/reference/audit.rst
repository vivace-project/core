Audit with EntityAudit
======================

VivaceAdminORMBundle can show the history of a record with the EntityAudit
bundle (the Composer package ``sonata-project/entity-audit-bundle``, version
1.x). The admin then gets a "History" page for each audited record, which lists
its revisions, shows a revision and compares two of them.

.. caution::

    The EntityAudit integration stays in VivaceAdminORMBundle 1.x and is
    removed in 2.0. For new applications, use `VivaceAuditBundle`_
    (``vivace-project/audit-bundle``) instead: it records the changes of your
    entities in a table of its own and gives the admin the same history pages
    without EntityAudit.

How EntityAudit Works
---------------------

EntityAudit creates a mirror table for the table of each audited entity, with
the suffix ``_audit``. Besides the columns of the entity, it has two more:

* ``rev``: the number of the revision, from a global ``revisions`` table, which
  holds the time and the user name of each revision;
* ``revtype``: ``INS``, ``UPD`` or ``DEL``, the kind of change.

So you can see the state of an entity and its associations at any revision.
EntityAudit hooks into Doctrine's schema tool, which creates the audit tables
together with the tables of your entities.

Installation
------------

Install EntityAudit:

.. code-block:: terminal

    $ composer require sonata-project/entity-audit-bundle:^1.1

If you don't use Symfony Flex, register its bundle::

    // config/bundles.php
    return [
        // ...
        SimpleThings\EntityAudit\SimpleThingsEntityAuditBundle::class => ['all' => true],
    ];

Then create the audit tables with a migration (``make:migration``) or with
``doctrine:schema:update``.

Choosing the Audited Entities
-----------------------------

When EntityAudit is installed, VivaceAdminORMBundle adds the entity class of
every Doctrine admin (``manager_type: orm``) to the entities EntityAudit
audits. An admin leaves its entity out with the tag attribute ``audit: false``:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.post:
            class: App\Admin\PostAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Post, manager_type: orm, audit: false }

With the option ``force`` set to ``false``, it is the other way round: only the
admins with ``audit: true`` in their tag are audited.

.. code-block:: yaml

    # config/packages/vivace_admin_orm.yaml
    vivace_admin_orm:
        audit:
            force: false

The entities you list in the configuration of EntityAudit itself
(``simple_things_entity_audit.audited_entities``) are audited as well.

The History in the Admin
------------------------

For an audited entity, the admin has three more routes, for example for the
admin of ``App\Entity\Post``:

* ``/admin/app/post/{id}/history``: the list of the revisions of a record;
* ``/admin/app/post/{id}/history/{revision}/view``: the record as it was at a
  revision;
* ``/admin/app/post/{id}/history/{baseRevision}/{compareRevision}/compare``:
  two revisions of the record side by side.

The edit and show pages link to the history with a "History" button. A user
needs the permission ``HISTORY`` of the admin to see it.

A revision is rendered with the fields of the show page (``configureShowFields()``).
When two revisions are compared, the template of each field is rendered twice,
once for each revision, and the rows whose values differ are marked. This
works for every field template that extends
``@VivaceAdmin/CRUD/base_show_field.html.twig`` and overrides only its block
``field``: the base template renders that block again with the value of the
second revision.

The Audit Block
---------------

With EntityAudit, the bundle also registers the block service
``vivace.admin_orm.block.audit`` of `VivaceBlockBundle`_. It lists the latest
revisions with the changed entities, for example on the dashboard:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            blocks:
                - type: vivace.admin_orm.block.audit
                  position: right
                  settings:
                      limit: 10

Its settings are ``limit`` (default: ``10``), the number of revisions, and
``template`` (default: ``@VivaceAdminORM/Block/block_audit.html.twig``).

Moving to VivaceAuditBundle
---------------------------

VivaceAuditBundle records every change of an entity that implements its
``AuditInterface`` as an entry with the state before and after the change, and
gives each admin of such an entity the history pages described above. The
admin uses one history per class: an entity that EntityAudit already audits
through this bundle keeps the history of EntityAudit. To move an entity, remove
EntityAudit (or set ``audit: false`` on its admin) and implement
``Vivace\AuditBundle\Model\AuditInterface``. The revisions that EntityAudit
recorded before are not converted; keep its tables if you need them. The
README of VivaceAuditBundle describes its installation and configuration.

.. _`VivaceAuditBundle`: https://github.com/vivace-project/audit-bundle
.. _`VivaceBlockBundle`: https://github.com/vivace-project/block-bundle
