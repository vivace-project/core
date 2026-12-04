The Routes
==========

You don't define routes for an admin: VivaceAdminBundle generates them from
the admin class, through the route loader you configured when installing it.
For the admin of ``App\Entity\Post``, they are:

=========================  ===============================
Route                      Path
=========================  ===============================
``admin_app_post_list``    ``/admin/app/post/list``
``admin_app_post_create``  ``/admin/app/post/create``
``admin_app_post_batch``   ``/admin/app/post/batch``
``admin_app_post_edit``    ``/admin/app/post/{id}/edit``
``admin_app_post_delete``  ``/admin/app/post/{id}/delete``
``admin_app_post_show``    ``/admin/app/post/{id}/show``
``admin_app_post_export``  ``/admin/app/post/export``
=========================  ===============================

An admin of an audited entity also gets the routes of the history (see
:doc:`Audit with EntityAudit </reference/audit>`), and an admin with ACLs the
route ``acl``. Use the console to see the routes of your admins:

.. code-block:: terminal

    $ php bin/console debug:router | grep admin_app_post

How to rename, remove or add routes is part of the documentation of
`VivaceAdminBundle`_.

Next, :doc:`the controller </tutorial/creating_your_first_admin_class/defining_crud_controller>`.

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
