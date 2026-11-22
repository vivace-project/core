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

The bundle provides the formats ``csv``, ``json``, ``xls``, ``xml`` and
``xlsx``. The ``xlsx`` format needs PhpSpreadsheet:

.. code-block:: terminal

    $ composer require phpoffice/phpspreadsheet

The option ``vivace_exporter.exporter.default_writers`` chooses the formats
of all admins. The `exporter`_ documentation describes its options, for
example the delimiter of CSV files, and how to add your own writers:

.. code-block:: yaml

    # config/packages/vivace_exporter.yaml
    vivace_exporter:
        exporter:
            default_writers: [csv, xlsx]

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
admin class. The formats must be ones the exporter provides::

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
when the file is opened (CSV injection). The ``json``, ``xml`` and ``xlsx``
formats are not affected. If such values can be exported, limit the formats
with ``getExportFormats()`` (see above), or neutralize the values, for example
with a getter in ``configureExportFields()`` that puts a ``'`` in front of
them.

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
