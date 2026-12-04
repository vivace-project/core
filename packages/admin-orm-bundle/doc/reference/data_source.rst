Export Data Source
==================

When you export the list of an admin, the data source of the admin turns its
query into the rows of the export. For Doctrine entities, this is the service
``vivace.admin.data_source.orm``. It reads the entities in batches with
``Vivace\Exporter\Source\DoctrineORMQuerySourceIterator`` of
`Vivace Exporter`_, which converts the values of the exported fields into
scalars:

* dates (``\DateTimeInterface``) with the format ``r`` (RFC 2822, for example
  ``Mon, 21 Dec 2026 16:01:07 +0100``);
* backed enums with their value, other enums with their name;
* collections and arrays as a list in square brackets;
* other objects with their ``__toString()`` method.

The fields themselves are set by ``configureExportFields()`` in the admin; the
documentation of `VivaceAdminBundle`_ describes the export.

Changing the Format of Dates and Enums
--------------------------------------

The iterator has two methods for this: ``setDateTimeFormat()`` takes a format
of PHP's ``date()``, and ``useBackedEnumValue(false)`` exports the name of a
backed enum instead of its value. To call them, decorate the data source::

    // src/Admin/Exporter/DataSource.php
    namespace App\Admin\Exporter;

    use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminBundle\Exporter\DataSourceInterface;
    use Vivace\Exporter\Source\DoctrineORMQuerySourceIterator;

    final class DataSource implements DataSourceInterface
    {
        public function __construct(
            private DataSourceInterface $dataSource,
        ) {
        }

        public function createIterator(ProxyQueryInterface $query, array $fields): \Iterator
        {
            $iterator = $this->dataSource->createIterator($query, $fields);
            \assert($iterator instanceof DoctrineORMQuerySourceIterator);

            $iterator->setDateTimeFormat('Y-m-d H:i:s');
            $iterator->useBackedEnumValue(false);

            return $iterator;
        }
    }

.. code-block:: yaml

    # config/services.yaml
    services:
        App\Admin\Exporter\DataSource:
            decorates: vivace.admin.data_source.orm
            arguments: ['@.inner']

The decorated data source applies to the exports of all Doctrine admins. To
use a data source for a single admin, register it as a service of its own (not
decorating) and name it in the tag of the admin:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.order:
            class: App\Admin\OrderAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Order, manager_type: orm, data_source: App\Admin\Exporter\OrderDataSource }

.. _`Vivace Exporter`: https://github.com/vivace-project/exporter
.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
