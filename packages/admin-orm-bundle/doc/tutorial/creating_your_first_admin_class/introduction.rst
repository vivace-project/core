Creating Your First Admin Class
===============================

This tutorial builds the admin of a small blog with Doctrine entities: posts
with an embedded author, tags and comments. It shows what VivaceAdminORMBundle
does with the Doctrine mapping: guessing field types and filters, filtering by
associations, and editing associations in forms.

The tutorial assumes that VivaceAdminBundle is installed and its dashboard
works. Its documentation explains the installation and the basics of admin
classes in the chapter "Getting Started"; read it first if you are new to the
admin. See `VivaceAdminBundle`_.

The tutorial has four steps:

#. :doc:`Defining the entities </tutorial/creating_your_first_admin_class/defining_entities>`;
#. :doc:`The routes </tutorial/creating_your_first_admin_class/defining_routing>`
   the admin generates;
#. :doc:`A controller </tutorial/creating_your_first_admin_class/defining_crud_controller>`,
   if you need actions of your own;
#. :doc:`The admin classes </tutorial/creating_your_first_admin_class/defining_admin_class>`.

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
