Security
========

Users and Login
---------------

VivaceAdminBundle has no user management of its own. Users, the login and
the protection of the admin's URLs are the job of Symfony's security: a user
provider, a firewall with a login and ``access_control`` rules for ``/admin``.
The recipe :doc:`/cookbook/recipe_admin_login` shows a complete setup with a
user entity, a login form and a user menu with a logout link.

Vivace does not support SonataUserBundle, and has no bundle of its own for
users.

Inside the admin, a *security handler* decides which actions a user may
perform: listing, viewing, creating, editing, deleting and exporting the
objects of each admin.

Security Handlers
-----------------

The bundle comes with three security handlers:

``vivace.admin.security.handler.role``
    Grants the actions of an admin through roles, one role per admin and
    action (see `The Role Handler`_). This is the handler most applications
    use.

``vivace.admin.security.handler.acl``
    Uses roles and the access control lists of the Symfony ACL component,
    which also grant permissions on single objects (see `Access Control
    Lists`_).

``vivace.admin.security.handler.noop``
    Grants every action to everybody who passes the firewall. Use it when the
    firewall and ``access_control`` are all the protection you need.

Choose the handler with the ``security.handler`` option:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        security:
            handler: vivace.admin.security.handler.role

.. caution::

    Always set this option. Without it, the bundle uses the noop handler,
    which grants everything to everybody who passes the firewall, and
    triggers a deprecation notice: a later major version will use the role
    handler by default. If you want the noop handler, name it.

To write a handler of your own, see :doc:`advanced_configuration`.

The Role Handler
----------------

The role handler checks one role for each action of an admin. The role is
built from the code of the admin (its service id, unless the tag sets a
``code``) in upper case, with dots replaced by underscores, and the
permission: for the admin ``admin.product``, listing needs
``ROLE_ADMIN_PRODUCT_LIST`` and editing ``ROLE_ADMIN_PRODUCT_EDIT``.

=========== =====================================================
Permission  Grants
=========== =====================================================
``LIST``    the list, and the admin in the menu
``VIEW``    the show page of an object
``CREATE``  creating an object
``EDIT``    editing an object, also in the list
``DELETE``  deleting an object, also as a batch action
``EXPORT``  exporting the list
``HISTORY`` the history of an object
``ALL``     every permission of the admin, also your own ones
=========== =====================================================

==================================== ==============================================
Admin code                           Roles
==================================== ==============================================
``admin.product``                    ``ROLE_ADMIN_PRODUCT_{PERMISSION}``
``app.blog.admin.blog_post``         ``ROLE_APP_BLOG_ADMIN_BLOG_POST_{PERMISSION}``
``App\Admin\ProductAdmin``           ``ROLE_APP\ADMIN\PRODUCTADMIN_{PERMISSION}``
==================================== ==============================================

As the last line shows, an admin whose service id is its class name gets
unwieldy role names. Give such an admin a short ``code`` in its tag.

A user with the role of the ``role_super_admin`` option (default:
``ROLE_SUPER_ADMIN``) may perform every action of every admin:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        security:
            handler: vivace.admin.security.handler.role
            # may perform every action of every admin
            role_super_admin: ROLE_SUPER_ADMIN
            # sees every group of the "create" menu in the top bar, whatever
            # the roles of the group
            role_admin: ROLE_VIVACE_ADMIN

Granting the Roles
~~~~~~~~~~~~~~~~~~

Grant the roles through the role hierarchy of Symfony's security. Group them
into roles that describe what a person does, and give your users only these
roles:

.. code-block:: yaml

    # config/packages/security.yaml
    security:
        role_hierarchy:
            # reads the orders and the customers
            ROLE_SALES_READER:
                - ROLE_ADMIN_ORDER_LIST
                - ROLE_ADMIN_ORDER_VIEW
                - ROLE_ADMIN_CUSTOMER_LIST
                - ROLE_ADMIN_CUSTOMER_VIEW
            # does everything with orders and customers
            ROLE_SALES:
                - ROLE_ADMIN_ORDER_ALL
                - ROLE_ADMIN_CUSTOMER_ALL
            ROLE_SUPER_ADMIN: [ROLE_SALES]

        access_control:
            - { path: ^/admin, roles: ROLE_USER }

The role handler does not replace the firewall: protect the URLs of the admin
with ``access_control`` as well, so that only users who are logged in reach
them.

Checking Permissions
~~~~~~~~~~~~~~~~~~~~

The admin checks the permissions of the actions it handles itself. In your own
actions, templates and code, check them yourself; you pass the action, not
the role. In an admin class::

    // src/Admin/ProductAdmin.php
    if ($this->hasAccess('list')) {
        // ...
    }

In a controller that extends ``Vivace\AdminBundle\Controller\CRUDController``::

    // throws an AccessDeniedException if the user may not edit the object
    $this->admin->checkAccess('edit', $object);

In a template:

.. code-block:: html+twig

    {# templates/admin/product/show.html.twig #}
    {% if admin.hasAccess('edit', object) %}
        <a href="{{ admin.generateObjectUrl('edit', object) }}">Edit</a>
    {% endif %}

Your own actions can have permissions of their own. Map the action to a
permission in ``getAccessMapping()``; the role handler then checks
``ROLE_ADMIN_INVOICE_MARK_PAID`` for the action ``markPaid`` of the admin
``admin.invoice``::

    // src/Admin/InvoiceAdmin.php
    protected function getAccessMapping(): array
    {
        return [
            'markPaid' => 'MARK_PAID',
        ];
    }

See :doc:`advanced_configuration` and :doc:`/cookbook/recipe_custom_action`
for more.

Going Further
~~~~~~~~~~~~~

The role handler asks Symfony's authorization checker for the roles, with the
object as subject where there is one. It adds to Symfony's security, it does
not replace it, so you can `create your own voter`_ for rules that roles cannot
express. A voter that should be able to deny what a role grants needs the
``unanimous`` `access decision strategy`_: with the default ``affirmative``
strategy, the vote of the role voter is enough.

Access Control Lists
--------------------

The ACL handler adds permissions on single objects to the roles: the user who
creates an object owns it, and an owner can grant other users and roles
access to it in the ACL editor. It needs the Symfony ACL component and its
bundle:

.. code-block:: terminal

    $ composer require symfony/security-acl symfony/acl-bundle

Configuration
~~~~~~~~~~~~~

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        security:
            handler: vivace.admin.security.handler.acl

            # the users the ACL editor offers; a service that implements
            # Vivace\AdminBundle\Util\AdminAclUserManagerInterface
            acl_user_manager: App\Security\AclUserManager

            role_admin: ROLE_VIVACE_ADMIN
            role_super_admin: ROLE_SUPER_ADMIN

            # the roles of each admin and their permissions (these are the defaults)
            information:
                GUEST:  [VIEW, LIST]
                STAFF:  [EDIT, LIST, CREATE]
                EDITOR: [OPERATOR, EXPORT]
                ADMIN:  [MASTER]

            # permissions that do not need an object; DELETE allows the batch delete
            admin_permissions: [CREATE, LIST, DELETE, UNDELETE, EXPORT, OPERATOR, MASTER]

            # permissions on objects
            object_permissions: [VIEW, EDIT, HISTORY, DELETE, UNDELETE, OPERATOR, MASTER, OWNER]

The ACL component must know the permissions of the admin, so replace its
permission map with the one of the bundle, and configure the database
connection of the ACL tables:

.. code-block:: yaml

    # config/services.yaml
    services:
        security.acl.permission.map:
            class: Vivace\AdminBundle\Security\Acl\Permission\AdminPermissionMap

.. code-block:: yaml

    # config/packages/acl.yaml
    acl:
        connection: default

The ``acl_user_manager`` returns the users the ACL editor lists, for example
from your user repository::

    // src/Security/AclUserManager.php
    namespace App\Security;

    use App\Repository\UserRepository;
    use Vivace\AdminBundle\Util\AdminAclUserManagerInterface;

    final class AclUserManager implements AdminAclUserManagerInterface
    {
        public function __construct(
            private UserRepository $users,
        ) {
        }

        public function findUsers(): iterable
        {
            return $this->users->findAll();
        }
    }

Then create the ACL tables, the access control lists of the admins and, if
there are objects already, the access control lists of the objects:

.. code-block:: terminal

    $ php bin/console acl:init
    $ php bin/console vivace:admin:setup-acl
    $ php bin/console vivace:admin:generate-object-acl

Run ``vivace:admin:setup-acl`` again whenever you add an admin or change the
``information`` (see :doc:`console`).

Roles and Permissions
~~~~~~~~~~~~~~~~~~~~~

With the default ``information``, every admin has four roles, built like the
roles of the role handler, for example for ``admin.product``:

``ROLE_ADMIN_PRODUCT_GUEST``
    may view objects and list them;

``ROLE_ADMIN_PRODUCT_STAFF``
    may also edit and create objects;

``ROLE_ADMIN_PRODUCT_EDITOR``
    gets the ``OPERATOR`` permission, which includes deleting, and may export;

``ROLE_ADMIN_PRODUCT_ADMIN``
    gets the ``MASTER`` permission: everything, and granting other users
    access.

The user who creates an object in the admin becomes its owner and gets every
permission on it, so a staff user may delete their own objects.

Change the roles and their permissions for all admins with ``information``,
or for one admin with a ``setSecurityInformation`` call in its service
definition:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.product:
            class: App\Admin\ProductAdmin
            calls:
                - [setSecurityInformation, [{ GUEST: [VIEW, LIST], MANAGER: [MASTER] }]]
            tags:
                - { name: vivace.admin, model_class: App\Entity\Product, manager_type: orm, label: Products }

The vocabulary of access control lists:

**ACL**
    A list of access control entries. The admin uses two kinds: the ACL of an
    admin, created from its security information, and the ACL of each object.
**Object identity (OID)**
    What an ACL belongs to: the admin code for the ACL of an admin, the class
    and identifier for the ACL of an object.
**Security identity (SID)**
    Who an entry is about: a role, or a user for the owner of an object.
**ACE**
    An access control entry: a security identity and its permissions.
**Permission, bitmask**
    A permission is stored as a bitmask. A permission can include others: a
    user with ``EDIT`` also has ``VIEW``. The ``AdminPermissionMap`` defines
    which masks grant which permission.

.. note::

    Access control lists are not separate per admin. The permissions of an
    admin are class entries of its ACL, so admins that use the same PHP class
    share them. The ACL of an object belongs to the model class and the
    identifier of the object, so it applies in every admin that manages the
    model: a role that may edit an object in one admin may edit it in the
    other one too. If two admins of the same model need different
    permissions, use different model classes, the role handler or a voter of
    your own (see below).

How Access Is Granted
~~~~~~~~~~~~~~~~~~~~~

When the admin asks whether the user may perform an action, Symfony's access
decision manager asks its voters:

* the role voters grant the access if the user has the super admin role;
* the ACL voter grants a permission of an admin if one of the user's roles
  has it in the ACL of the admin, and a permission of an object if the user or
  one of their roles has it in the ACL of the object, or owns the object.

.. note::

    The ACL voter needs the object identity of an object, which Symfony builds
    from its ``getId()`` method, or from ``getObjectIdentifier()`` if the
    object implements ``DomainObjectInterface``. If it cannot build one, for
    example because the model has no ``getId()`` method, uses a composite key
    or is not saved yet, the voter grants the access by default. That also
    applies to the new rows of an embedded collection. To deny the access to
    such objects, turn that option of the ACL bundle off:

    .. code-block:: yaml

        # config/packages/acl.yaml
        acl:
            voter:
                allow_if_object_identity_unavailable: false

In templates and code, use ``hasAccess()`` of the admin, which includes the
super admin role, or Symfony's ``is_granted()``:

.. code-block:: html+twig

    {# templates/admin/product/show.html.twig #}
    {# may the user edit objects of this admin? #}
    {% if admin.hasAccess('edit') %}
        {# ... #}
    {% endif %}

    {# may the user delete this object, for example as its owner? #}
    {% if admin.hasAccess('delete', object) %}
        {# ... #}
    {% endif %}

    {# the same with Symfony's function #}
    {% if is_granted('ROLE_SUPER_ADMIN') or is_granted('DELETE', object) %}
        {# ... #}
    {% endif %}

Objects created outside the admin, for example in a command or an import,
have no ACL. Create it with ``vivace:admin:generate-object-acl``, or in your
code with the ``createObjectSecurity()`` method of the admin.

The same goes for deleting: the admin deletes the ACL of an object it
deletes, but an object deleted elsewhere keeps its ACL. A new object that
later gets the same identifier inherits its entries, including the old
owner. So when your code deletes objects outside the admin, delete their ACL
as well, with the ``deleteAcl()`` method of the ACL security handler (the
service ``vivace.admin.security.handler.acl``). Build the object identity
before you delete the object, because Doctrine resets a generated identifier
once the object is deleted::

    // src/Catalog/ProductRemover.php
    use Symfony\Component\Security\Acl\Domain\ObjectIdentity;

    // ...
    $objectIdentity = ObjectIdentity::fromDomainObject($product);

    $this->entityManager->remove($product);
    $this->entityManager->flush();

    $this->aclSecurityHandler->deleteAcl($objectIdentity);

The list shows all objects of an admin; the access control lists apply to the
actions on single objects. To show a user only some objects, restrict the
query of the list in the ``configureQuery()`` method of the admin.

Additional Rules
~~~~~~~~~~~~~~~~

Rules that access control lists cannot express go into a voter of your own.
This voter keeps users who are not super admins from editing or deleting
super admins::

    // src/Security/Voter/SuperAdminVoter.php
    namespace App\Security\Voter;

    use App\Entity\User;
    use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
    use Symfony\Component\Security\Core\Authorization\Voter\Vote;
    use Symfony\Component\Security\Core\Authorization\Voter\Voter;

    /**
     * @extends Voter<string, User>
     */
    final class SuperAdminVoter extends Voter
    {
        protected function supports(string $attribute, mixed $subject): bool
        {
            return \in_array($attribute, ['EDIT', 'DELETE'], true) && $subject instanceof User;
        }

        protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
        {
            $user = $token->getUser();

            return !\in_array('ROLE_SUPER_ADMIN', $subject->getRoles(), true)
                || ($user instanceof User && \in_array('ROLE_SUPER_ADMIN', $user->getRoles(), true));
        }
    }

The voter only denies anything with the ``unanimous`` strategy, because the
ACL voter grants the permission at the same time:

.. code-block:: yaml

    # config/packages/security.yaml
    security:
        access_decision_manager:
            strategy: unanimous

The check needs the object, so pass it wherever you check the permission, as
in ``admin.hasAccess('edit', object)``.

The ACL Editor
~~~~~~~~~~~~~~

With the ACL handler, every object has an ACL editor, reachable with the
"ACL" button of its show and edit pages: a table of users and roles and their
permissions on the object. It needs the ``MASTER`` permission on the object.
Only an owner of the object can grant ``MASTER`` and ``OWNER``.

The editor lists the users of the ``acl_user_manager`` and all roles: those of
the admins and those of the role hierarchy. To list other users or roles,
override ``getAclUsers()`` or ``getAclRoles()`` in the controller of the
admin. Both return a ``Traversable``::

    // src/Controller/ProductAdminController.php
    namespace App\Controller;

    use Vivace\AdminBundle\Controller\CRUDController;

    final class ProductAdminController extends CRUDController
    {
        protected function getAclRoles(): \Traversable
        {
            return new \ArrayIterator(['ROLE_SALES', 'ROLE_CATALOG']);
        }
    }

.. _`create your own voter`: https://symfony.com/doc/current/security/voters.html
.. _`access decision strategy`: https://symfony.com/doc/current/security/voters.html#changing-the-access-decision-strategy
