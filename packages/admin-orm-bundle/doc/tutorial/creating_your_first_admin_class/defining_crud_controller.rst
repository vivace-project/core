The Controller
==============

The actions of an admin (list, create, edit, ...) are methods of a controller.
If you configure none, an admin uses ``Vivace\AdminBundle\Controller\CRUDController``,
which has all standard actions. The blog of this tutorial needs nothing else,
so you can go straight to :doc:`the admin classes </tutorial/creating_your_first_admin_class/defining_admin_class>`.

You need a controller of your own when an admin gets actions of its own or
changes a standard action. It extends ``CRUDController``::

    // src/Controller/Admin/CommentAdminController.php
    namespace App\Controller\Admin;

    use Vivace\AdminBundle\Controller\CRUDController;

    final class CommentAdminController extends CRUDController
    {
        // your actions
    }

The tag of the admin names the controller with the attribute ``controller``:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.comment:
            class: App\Admin\CommentAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Comment, controller: App\Controller\Admin\CommentAdminController, manager_type: orm, label: Comments }

The controller is a service, like the other controllers of your application.
When it is called, the admin it belongs to is available as ``$this->admin``.
