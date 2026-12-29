Console Commands
================

VivaceAdminBundle provides the following console commands:

* ``make:vivace:admin`` generates an admin class (it needs the Symfony
  MakerBundle);
* ``vivace:admin:list`` lists the admins of the application;
* ``vivace:admin:explain`` shows how an admin is configured;
* ``vivace:admin:setup-acl`` and ``vivace:admin:generate-object-acl`` create
  access control lists (only with the ``symfony/security-acl`` package).

make:vivace:admin
-----------------

The ``make:vivace:admin`` command generates an admin class for a model class,
optionally a controller for it, and registers the admin as a service. It is a
command of the `Symfony MakerBundle`_, so install that bundle first:

.. code-block:: terminal

    $ composer require --dev symfony/maker-bundle

Pass the fully qualified model class as the argument. Slashes work as well as
backslashes, so you don't have to escape the backslashes in the shell:

.. code-block:: terminal

    $ php bin/console make:vivace:admin App/Entity/Product

The command asks for the missing values: the name of the admin class, the
model manager (only if there is more than one), whether to generate a
controller and whether to add the service to a configuration file. The values
you pass as options are the defaults of these questions:

``--admin``, ``-a``
    The admin class name, created in ``src/Admin/``. Default: the model class
    name with the suffix ``Admin`` (``ProductAdmin``).

``--controller``, ``-c``
    The controller class name, created in ``src/Controller/``. The command
    asks for it only if you want a controller; the suggestion is the model
    class name with the suffix ``AdminController``. The controller extends the
    configured ``default_controller``.

``--manager``, ``-m``
    The service id of the model manager, for example
    ``vivace.admin.manager.orm``. Default: the first registered model manager.

``--services``, ``-s``
    The YAML file in ``config/`` the service definition is added to. Default:
    ``admin.yaml`` if ``config/admin.yaml`` exists, else ``services.yaml``.

``--id``, ``-i``
    The service id of the admin. Default: ``admin.`` followed by the admin
    class name without the suffix ``Admin`` in snake case
    (``admin.product``).

With ``--no-interaction`` the command asks nothing: it generates the admin
class, the controller only if you pass ``--controller`` and the service
definition only if you pass ``--services``.

The generated admin adds every field the model manager can export to the
filters, the list, the form and the show page. The service definition puts the
admin into the menu group ``admin`` with the model class name as label; adjust
both, and the fields, to your needs (see
:doc:`/getting_started/creating_an_admin`).

vivace:admin:list
-----------------

The ``vivace:admin:list`` command prints the code of every admin of the
application and the model class it manages. The code is the service id of the
admin unless its service tag sets another one.

.. code-block:: terminal

    $ php bin/console vivace:admin:list

vivace:admin:explain
--------------------

The ``vivace:admin:explain`` command shows the configuration of one admin: its
class, model class, controller, model manager, the builders, the parent admin
of a child admin, the routes with their paths, the list columns and filters
with their types and templates, the form themes and the form fields. Pass the
admin code as the argument:

.. code-block:: terminal

    $ php bin/console vivace:admin:explain admin.product

This is the quickest way to find out the route names of an admin (see
:doc:`routing`) and the templates its fields use.

vivace:admin:setup-acl
----------------------

The ``vivace:admin:setup-acl`` command creates or updates the access control
lists of all admins: for each admin, it grants the roles of its security
information (``ROLE_ADMIN_PRODUCT_GUEST``, ``ROLE_ADMIN_PRODUCT_STAFF``, ...)
their permissions. Run it whenever you add an admin or change the security
information:

.. code-block:: terminal

    $ php bin/console vivace:admin:setup-acl

The command and the next one exist only if the ``symfony/security-acl``
package is installed. See :doc:`security` for the setup of access control
lists.

vivace:admin:generate-object-acl
--------------------------------

The ``vivace:admin:generate-object-acl`` command creates the access control
lists of objects that already exist, for example objects created before you
switched to ACL or outside the admin:

.. code-block:: terminal

    $ php bin/console vivace:admin:generate-object-acl

It supports three options:

``--object_owner``
    The username that becomes the owner of every object.

``--user_model``
    The fully qualified class name of your user class, needed with an owner.
    Without it, the command asks for it.

``--step``
    Asks for each admin whether to generate the access control lists of its
    objects and which owner to set.

Running it again for objects that already have an access control list does
not add the same owner a second time.

Admins whose model manager has no ACL manipulator are skipped;
``vivace-project/admin-orm-bundle`` provides one for the Doctrine ORM.

.. _`Symfony MakerBundle`: https://symfony.com/bundles/SymfonyMakerBundle/current/index.html
