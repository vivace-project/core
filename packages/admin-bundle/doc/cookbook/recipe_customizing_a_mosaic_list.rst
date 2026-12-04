Customizing the Mosaic List
===========================

Besides the table, a list can show its objects as a mosaic: a grid of tiles,
each with an image, a title and a description. The button to switch between
the two views appears above the list.

The mosaic button shows for every admin by default. Turn it off for all
admins and on for single ones with the ``show_mosaic_button`` option and tag
attribute:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        show_mosaic_button: false

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.product:
            class: App\Admin\ProductAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Product, manager_type: orm, label: Products, show_mosaic_button: true }

The Content of a Tile
---------------------

A tile shows the metadata of its object, which the admin returns from
``getObjectMetadata()``. By default, the title is the string representation
of the object, and there is neither a description nor an image. Return a
``Vivace\AdminBundle\Object\Metadata`` with a title, a description and the
URL of an image::

    // src/Admin/ProductAdmin.php
    namespace App\Admin;

    use App\Entity\Product;
    use Symfony\Component\Asset\Packages;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Object\Metadata;
    use Vivace\AdminBundle\Object\MetadataInterface;

    /**
     * @extends AbstractAdmin<Product>
     */
    final class ProductAdmin extends AbstractAdmin
    {
        public function __construct(
            private Packages $packages,
        ) {
            parent::__construct();
        }

        public function getObjectMetadata(object $object): MetadataInterface
        {
            return new Metadata(
                $object->getName(),
                \sprintf('%s, CHF %s', $object->getCategory()?->getName(), $object->getPrice()),
                null !== $object->getImagePath() ? $this->packages->getUrl($object->getImagePath()) : null,
            );
        }
    }

The image can also be a ``data:`` URI. A tile without an image shows the
image of the ``mosaic_background`` option, which you can replace for all
admins:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            # an asset path or a data: URI
            mosaic_background: 'images/no-picture.png'

A tile links to the edit page of its object, or to the show page if the user
may not edit it.

The Template of the Tiles
-------------------------

The tiles are rendered by the ``outer_list_rows_mosaic`` template,
``@VivaceAdmin/CRUD/list_outer_rows_mosaic.html.twig``. Extend it and
override its blocks to change what a tile shows; the variables are ``object``
and ``meta``, the metadata of the object:

``vivace_mosaic_background``
    The image of the tile.

``vivace_mosaic_default_view``
    What is shown on the image, by default a label with the identifier.

``vivace_mosaic_hover_view``
    What is shown on the image while the mouse is over the tile, by default
    the identifier and the description.

``vivace_mosaic_description``
    The text below the image, by default the title, cut after 40 characters.

.. code-block:: html+twig

    {# templates/admin/product/list_outer_rows_mosaic.html.twig #}
    {% extends '@VivaceAdmin/CRUD/list_outer_rows_mosaic.html.twig' %}

    {% block vivace_mosaic_default_view %}
        {% if not object.active %}
            <span class="mosaic-box-label label label-default pull-right">Not for sale</span>
        {% endif %}
    {% endblock %}

    {% block vivace_mosaic_hover_view %}
        <span class="mosaic-box-label label label-primary pull-right">{{ object.sku }}</span>
        {{ meta.description }}
        <br>{{ object.stock }} in stock
    {% endblock %}

    {% block vivace_mosaic_description %}
        {{ meta.title|u.truncate(30, '...') }}
    {% endblock %}

Set the template for the admin, for example in its ``configure()`` method::

    // src/Admin/ProductAdmin.php
    protected function configure(): void
    {
        $this->setTemplate('outer_list_rows_mosaic', 'admin/product/list_outer_rows_mosaic.html.twig');
    }

The whole tile is a link to the object, so don't put links into the blocks.

.. note::

    The markup above uses the classes of the admin's own layout (Bootstrap 3).
    ``vivace-project/adminlte-theme-bundle`` renders the mosaic with its own
    template and the same blocks; use Bootstrap 5 classes there, for example
    ``badge text-bg-secondary`` instead of ``label label-default``.
