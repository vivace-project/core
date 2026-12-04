Extensions
==========

Admin extensions add or change features of one or more admins without
changing their classes. An extension can add fields to the form, the list, the
filters and the show page, add routes and actions, change the query of the
list, react to the saving of objects and more. Use them for features that
several admins share, and to change admins of other bundles: most admin
classes are ``final``, so an extension is the way to customize them.

Creating an Extension
---------------------

An extension implements ``Vivace\AdminBundle\Admin\AdminExtensionInterface``.
Extend ``Vivace\AdminBundle\Admin\AbstractAdminExtension``, which implements
every method of the interface with an empty body, and override the methods you
need. This extension adds a ``position`` field to the form of the admin
``admin.page``::

    // src/Admin/Extension/PositionExtension.php
    namespace App\Admin\Extension;

    use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
    use Vivace\AdminBundle\Admin\AbstractAdminExtension;
    use Vivace\AdminBundle\Form\FormMapper;

    /**
     * @extends AbstractAdminExtension<object>
     */
    #[AutoconfigureTag('vivace.admin.extension', ['target' => 'admin.page'])]
    final class PositionExtension extends AbstractAdminExtension
    {
        public function configureFormFields(FormMapper $form): void
        {
            $form->add('position');
        }
    }

The methods of an extension are named like those of the admin, but most of
them get the admin as their first argument, because one extension serves many
admins: ``configureRoutes(AdminInterface $admin, RouteCollectionInterface
$collection)``, ``configureQuery(AdminInterface $admin, ProxyQueryInterface
$query)``, ``prePersist(AdminInterface $admin, object $object)``,
``configureActionButtons(AdminInterface $admin, array $list, string $action,
?object $object = null)`` and so on. The mappers of the ``configure*Fields()``
methods know their admin, ``$form->getAdmin()``.

The extension runs after the admin: its ``configureFormFields()`` is called
after the one of the admin, so it can add fields to the admin's groups and
tabs (see :doc:`action_create_edit`) or remove fields.

Choosing the Admins
-------------------

With the Service Tag
~~~~~~~~~~~~~~~~~~~~

A service with the ``vivace.admin.extension`` tag is an extension. The
attributes of the tag choose the admins; the extension applies to an admin if
one of them matches:

======================= ==================================================================
Attribute               The extension applies to
======================= ==================================================================
``target``              the admin with this service id
``global``              all admins, if ``true``
``extends``             admins whose model class extends this class
``implements``          admins whose model class implements this interface
``instanceof``          admins whose model class is this class or extends it
``uses``                admins whose model class uses this trait
``admin_extends``       admins whose admin class extends this class
``admin_implements``    admins whose admin class implements this interface
``admin_instanceof``    admins whose admin class is this class or extends it
``admin_uses``          admins whose admin class uses this trait
``priority``            (an integer) the order: the higher, the earlier the extension runs
======================= ==================================================================

Each attribute takes one value. To apply an extension to several targets, tag
it several times, or use the configuration below. With autoconfiguration, the
``AutoconfigureTag`` attribute of the example tags the class; in YAML, the
tag looks like this:

.. code-block:: yaml

    # config/services.yaml
    services:
        App\Admin\Extension\TimestampExtension:
            tags:
                - { name: vivace.admin.extension, implements: App\Model\TimestampableInterface }

With the Configuration
~~~~~~~~~~~~~~~~~~~~~~

The ``extensions`` option of the configuration does the same without a tag.
Its keys are the service ids of the extensions; each option takes a list, and
``admins`` takes service ids of admins:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        extensions:
            App\Admin\Extension\PublishExtension:
                admins:
                    - admin.article
                implements:
                    - App\Model\PublishableInterface
                extends:
                    - App\Entity\AbstractDocument
                instanceof:
                    - App\Entity\Page
                uses:
                    - App\Model\TimestampableTrait
                admin_implements:
                    - App\Admin\PublishableAdminInterface
                admin_extends:
                    - App\Admin\AbstractContentAdmin
                admin_instanceof:
                    - App\Admin\MediaAdmin
                admin_uses:
                    - App\Admin\LoggableAdminTrait
                excludes:
                    - admin.blog
                    - admin.news
                priority: 10

``global: true`` applies the extension to all admins, and ``excludes`` lists
admins the extension never applies to, whatever the other options say. The
extension service needs no tag; it must only exist.

This is how bundles ship extensions that you enable for your admins, for
example the record lock of ``vivace-project/admin-lock-bundle``:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        extensions:
            vivace_admin_lock.admin_extension:
                admins:
                    - admin.order
                    - admin.product

In the Admin Class
~~~~~~~~~~~~~~~~~~

An admin can also add or remove an extension itself, in its ``configure()``
method::

    // src/Admin/PublishStatusAdmin.php
    namespace App\Admin;

    use App\Admin\Extension\PublishStatusExtension;
    use Vivace\AdminBundle\Admin\AbstractAdmin;

    final class PublishStatusAdmin extends AbstractAdmin
    {
        protected function configure(): void
        {
            if ($this->isPublishable()) {
                $this->addExtension(new PublishStatusExtension());
            }
        }
    }

``removeExtension()`` removes an extension the admin got from the container.

.. tip::

    The admin caches its routes and watches the files of its class and of its
    extensions. After you add an extension that adds routes to an existing
    admin, clear the cache (see :doc:`troubleshooting`).

Reordering Fields
-----------------

The fields of an extension come after those of the admin. The mappers have a
``reorder()`` method that sets the order of the fields of the current group;
the fields you don't name keep their place after the named ones::

    // src/Admin/Extension/PositionExtension.php
    public function configureFormFields(FormMapper $form): void
    {
        $form
            ->with('main')
                ->add('position')
                ->reorder([
                    'url',
                    'position',
                ])
            ->end();
    }

The ``position`` field now appears right after ``url`` in the group ``main``.
The list, show and filter mappers have a ``reorder()`` method as well.
