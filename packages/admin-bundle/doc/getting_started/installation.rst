Installation
============

This chapter sets up the admin in your application. At its end, you see an
empty dashboard; the :doc:`next chapter </getting_started/creating_an_admin>`
adds the first admin to it.

.. note::

    For a new application, the `Vivace CLI`_ does the steps of this chapter in
    one command: it creates a Symfony project with the admin, the Doctrine ORM,
    the AdminLTE theme and a login page. Continue with the
    :doc:`next chapter </getting_started/creating_an_admin>` then.

    .. code-block:: terminal

        $ vivace new my-admin

Installing the Packages
-----------------------

Install the bundle together with a storage bundle. Most applications use the
Doctrine ORM and ``vivace-project/admin-orm-bundle``:

.. code-block:: terminal

    $ composer require vivace-project/admin-bundle vivace-project/admin-orm-bundle

Then check that ``config/bundles.php`` contains every bundle the admin relies
on, as described in the :doc:`installation instructions </index>`. Symfony
Flex registers most of them, but not ``VivaceFormBundle``,
``VivaceTwigBundle`` and ``VivaceExporterBundle``.

This guide assumes that you know the basics of the Doctrine ORM and have set
up a database. You can learn more in the `Databases and the Doctrine ORM`_
chapter of the Symfony documentation.

Configuring the Admin
---------------------

Create the configuration file of the bundle. The only option you should always
set is the security handler, the service that decides who may do what in the
admin:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        title: 'Acme Admin'
        security:
            handler: vivace.admin.security.handler.role

``vivace.admin.security.handler.role`` grants an action of an admin to the
users who have the matching role, for example ``ROLE_ADMIN_CATEGORY_LIST`` to
list the objects of the admin ``admin.category``, and grants everything to
users with ``ROLE_SUPER_ADMIN``. If you only need the firewall to protect the
admin, use ``vivace.admin.security.handler.noop`` instead: it grants every
action to everybody who passes the firewall. When you leave the option out, the
bundle falls back to the noop handler and triggers a deprecation notice. The
:doc:`security chapter </reference/security>` explains the handlers in detail.

``title`` is the name shown in the header of the admin and in the title of the
browser window. All other options have defaults; the
:doc:`configuration reference </reference/configuration>` lists them.

Loading the Routes
------------------

The admin has two kinds of routes: a few fixed routes (the dashboard, the
search and the routes its JavaScript calls) and the routes of your admin
classes, which the bundle generates from them. Load both in a routing file of
your application:

.. code-block:: yaml

    # config/routes/vivace_admin.yaml
    vivace_admin:
        resource: '@VivaceAdminBundle/Resources/config/routing/vivace_admin.php'
        prefix: /admin

    vivace_admin_routes:
        resource: .
        type: vivace_admin
        prefix: /admin

The second import has the unusual resource ``.`` because Symfony requires a
resource for every import. The route loader of the type ``vivace_admin``
ignores it and generates the routes of all registered admins instead.

You can choose another prefix than ``/admin``, as long as both imports use
the same one.

Securing the Admin
------------------

The admin is a part of your application like any other, so you protect it
with the `Symfony Security`_ component: a firewall that authenticates the
users, and an access control rule that requires a role for the URLs of the
admin:

.. code-block:: yaml

    # config/packages/security.yaml
    security:
        # ...
        access_control:
            - { path: ^/admin, roles: ROLE_ADMIN }

With the role security handler, give the users who may do everything the role
``ROLE_SUPER_ADMIN``, for example through the role hierarchy:

.. code-block:: yaml

    # config/packages/security.yaml
    security:
        # ...
        role_hierarchy:
            ROLE_SUPER_ADMIN: [ROLE_ADMIN]

The :doc:`Users and Login </cookbook/recipe_admin_login>`
recipe shows a complete setup with a user entity and a login form.

Enabling the Translator
-----------------------

The admin translates all its labels and messages with the Symfony translator.
If you installed ``symfony/translation`` with Symfony Flex, the translator is
already enabled. Otherwise, enable it as described in the `Translations`_
chapter of the Symfony documentation; without it, building the container fails
with the message ``The "translator" service is not yet enabled``.

The Admin Interface
-------------------

Clear the cache, start your web server (for example with ``symfony
server:start``), log in and open ``/admin/dashboard``. The URL ``/admin/``
redirects to the dashboard as well.

.. code-block:: terminal

    $ php bin/console cache:clear

The dashboard is still empty: no admin class exists yet. You'll create the
first one in the :doc:`next chapter </getting_started/creating_an_admin>`.

.. _`Databases and the Doctrine ORM`: https://symfony.com/doc/current/doctrine.html
.. _`Symfony Security`: https://symfony.com/doc/current/security.html
.. _`Translations`: https://symfony.com/doc/current/translation.html
.. _`Vivace CLI`: https://docs.vivace-project.org/cli/
