The Export Action
=================

The export action downloads the objects of a list as a file, for example as
CSV or as a spreadsheet. It exports all objects that match the current filters
of the list, in the current sort order, not only the current page. This
chapter covers the export and its options.

Enabling the Export
-------------------

The export relies on ``vivace-project/exporter``, which the admin installs.
Register its bundle to enable the export (see the
:doc:`installation instructions </index>`)::

    // config/bundles.php
    return [
        // ...
        Vivace\Exporter\Bridge\Symfony\VivaceExporterBundle::class => ['all' => true],
    ];

The list then has a "Download" menu with the export formats. Without the
bundle, the menu is missing.

The bundle provides the formats ``csv``, ``json``, ``xls`` and ``xml``, and
the spreadsheet formats ``xlsx`` and ``ods`` with OpenSpout or PhpSpreadsheet
(``ods`` with PhpSpreadsheet 5.10 or later). OpenSpout exports any number of
rows with little memory:

.. code-block:: terminal

    $ composer require openspout/openspout

The list offers ``xlsx`` as soon as one of the two libraries is installed,
and ``ods`` when you add it to the option
``vivace_exporter.exporter.default_writers``, which chooses the formats of
all admins. The `exporter`_ documentation describes the options, for example
the delimiter of CSV files or the library of the spreadsheet formats, and how
to add your own writers:

.. code-block:: yaml

    # config/packages/vivace_exporter.yaml
    vivace_exporter:
        exporter:
            default_writers: [csv, xlsx, ods]

The name of the downloaded file consists of the class name of the model and
the time, for example ``export_customer_2026_12_06_14_30_00.csv``.

Routes
------

You can disable the export by removing its route in your admin class. See
:doc:`Routing </reference/routing>` for more about routes::

    // src/Admin/PersonAdmin.php
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class PersonAdmin extends AbstractAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            $collection->remove('export');
        }
    }

The export also checks the ``EXPORT`` permission of the security handler, so
you can allow it to some users only, see :doc:`Security </reference/security>`.

Choosing the Formats of an Admin
--------------------------------

To offer other formats in one admin, override ``getExportFormats()`` in the
admin class. The formats must be ones the exporter provides, so ``ods`` must
be in ``default_writers`` as well::

    // src/Admin/CustomerAdmin.php

    // ...
    public function getExportFormats(): array
    {
        return ['csv', 'xlsx', 'json'];
    }

Choosing the Exported Fields
----------------------------

By default, the export contains the fields of the model that the storage
bundle knows; with the Doctrine ORM, these are all mapped fields, without the
associations.

.. warning::

    The default fields include fields the admin shows nowhere, such as
    password hashes or tokens, and everybody with the ``EXPORT`` permission
    gets them. Choose the fields explicitly for admins of models with such
    data.

To choose the fields of an admin, override ``configureExportFields()``::

    // src/Admin/CustomerAdmin.php

    // ...
    protected function configureExportFields(): array
    {
        return [
            'Number' => 'number',
            'Name' => 'name',
            'Account manager' => 'accountManager.email',
            'Type' => 'type',
            'Address' => 'fullAddress',
        ];
    }

Each value is a property path: a property, a getter like ``getFullAddress()``
for ``fullAddress``, or a path through related objects like
``accountManager.email``. A path that ends at a missing related object
exports an empty value.

The keys are the column headers. Without a key, the admin builds the header
from the field name with its label translator strategy and translates it in
its translation domain, so you can translate the headers in your translation
files.

The exporter turns the values into text: dates in the format ``r`` of PHP
(for example ``Sun, 06 Dec 2026 14:30:00 +0100``), backed enums as their
value, other objects with their ``__toString()`` method, and collections as a
list in square brackets.

You can also change the fields with an admin extension, which receives the
fields of the admin class::

    // src/Admin/Extension/HideUpdatedAtExtension.php
    namespace App\Admin\Extension;

    use Vivace\AdminBundle\Admin\AbstractAdminExtension;
    use Vivace\AdminBundle\Admin\AdminInterface;

    final class HideUpdatedAtExtension extends AbstractAdminExtension
    {
        public function configureExportFields(AdminInterface $admin, array $fields): array
        {
            return array_filter($fields, static fn (string $field): bool => 'updatedAt' !== $field);
        }
    }

See :doc:`Extensions </reference/extensions>` for how to register an
extension.

Exporting Values Entered by Users
---------------------------------

The writers write the values as they are. If users can enter the exported
values, keep in mind that spreadsheet applications treat a value that starts
with ``=``, ``+``, ``-`` or ``@`` in a ``csv`` or ``xls`` file as a formula
when the file is opened (CSV injection). The ``json``, ``xml``, ``xlsx`` and
``ods`` formats are not affected: their writers store such a value as text. If such values can be exported, limit the formats
with ``getExportFormats()`` (see above), or neutralize the values, for example
with a getter in ``configureExportFields()`` that puts a ``'`` in front of
them.

Large Exports
-------------

The export streams the rows from the database to the file: the Doctrine ORM
data source reads the objects one by one and clears the entity manager every
100 rows. Memory is used elsewhere:

* **The spreadsheet library.** PhpSpreadsheet keeps the whole spreadsheet in
  memory, about 0.7 KB per cell; OpenSpout only the current row. With both
  installed, ``xlsx`` uses PhpSpreadsheet unless you choose OpenSpout:

  .. code-block:: yaml

      # config/packages/vivace_exporter.yaml
      vivace_exporter:
          writers:
              xlsx:
                  engine: openspout

  OpenSpout writes the rows to the temporary directory of the system until
  the export is finished, about 0.5 KB per row for ``xlsx`` and 1.6 KB for
  ``ods`` with ten columns. The option ``temporary_directory`` of the writer
  sets another directory, for example if ``/tmp`` is small or a ``tmpfs``.
* **The database driver.** ``pdo_mysql`` loads the whole result of a query
  into memory by default (buffered queries), and so does ``pdo_pgsql``. With
  MySQL, a connection without buffered queries for the export avoids it.
* **The development environment.** The profiler and the query log keep every
  query. Try large exports in the ``prod`` environment.

Two more things limit large exports:

* **Time.** ``xlsx`` and ``ods`` files are zip archives, which are complete
  only at the end: the browser gets the first byte when the export is
  finished. The export must end within ``max_execution_time`` of PHP (30
  seconds by default) and the timeout of a proxy in front of PHP, such as
  ``fastcgi_read_timeout`` of nginx (60 seconds by default). A ``csv`` export
  sends each row right away.
* **Related objects.** After each clear of the entity manager, Doctrine loads
  the related objects of the export fields again, such as the customer of
  ``customer.name``, with a query each. A data source of your own (see below)
  that fetch-joins them makes the export faster. The data source of
  VivaceAdminORMBundle selects only the objects of the admin, so such a data
  source creates the ``Vivace\Exporter\Source\DoctrineORMQuerySourceIterator``
  itself.

Customizing the Query of the Export
-----------------------------------

The export uses the query of the list with its filters and its sorting. To
change it, write a data source: a class that implements
``Vivace\AdminBundle\Exporter\DataSourceInterface`` and creates the iterator
the exporter reads the rows from::

    // src/Admin/Exporter/CustomerDataSource.php
    namespace App\Admin\Exporter;

    use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminBundle\Exporter\DataSourceInterface;

    final class CustomerDataSource implements DataSourceInterface
    {
        public function __construct(
            private readonly DataSourceInterface $dataSource,
        ) {
        }

        public function createIterator(ProxyQueryInterface $query, array $fields): \Iterator
        {
            // change the query, e.g. $query->getQueryBuilder() with the Doctrine ORM

            return $this->dataSource->createIterator($query, $fields);
        }
    }

Then set it as the data source of the admin, with the ``data_source``
attribute of the service tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        App\Admin\Exporter\CustomerDataSource:
            arguments:
                $dataSource: '@vivace.admin.data_source.orm'

        admin.customer:
            class: App\Admin\CustomerAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Customer, manager_type: orm, label: Customers, data_source: App\Admin\Exporter\CustomerDataSource }

To use a data source for all admins, set it in the option
``default_admin_services.data_source`` of the configuration.

.. _`exporter`: https://github.com/vivace-project/exporter
