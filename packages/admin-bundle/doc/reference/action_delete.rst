The Delete Action
=================

This chapter covers the delete action and the ways to restrict it.

How Deleting Works
------------------

Users reach the delete action through the "Delete" button of the edit page
or the ``delete`` action in the actions column of the list (see
:doc:`The List Action </reference/action_list>`). The batch action "Delete"
deletes several objects at once, see below.

The delete action first shows a confirmation page with the template
``@VivaceAdmin/CRUD/delete.html.twig`` (the ``delete`` template of the
configuration). Confirming submits a form with a CSRF token. The admin then
deletes the object, shows a message and returns to the list.

If the storage bundle fails to delete the object, for example because the
database refuses it for a foreign key, the admin shows an error message and
logs the error. In debug mode, it throws the exception instead, so you see
what went wrong. To show your own message, override
``handleModelManagerThrowable()`` in your controller; the string it returns
replaces the generic message. It is rendered as HTML, so escape the values it
contains, for example with ``$this->escapeHtml()``.

Routes
------

You can disable deleting objects by removing the corresponding route in your
admin class. Without the ``delete`` route, the batch action "Delete" disappears
as well. See :doc:`Routing </reference/routing>` for more about routes::

    // src/Admin/PersonAdmin.php
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    final class PersonAdmin extends AbstractAdmin
    {
        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            $collection->remove('delete');
        }
    }

To keep the action but deny it to some users, use the security handler, see
:doc:`Security </reference/security>`.

Preventing the Deletion of Some Objects
---------------------------------------

To refuse the deletion of a single object, for example of a customer who
still has orders, override ``preDelete()`` in the controller of the admin. If
it returns a response, the admin returns it instead of deleting the object::

    // src/Controller/Admin/CustomerAdminController.php
    namespace App\Controller\Admin;

    use App\Entity\Customer;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Vivace\AdminBundle\Controller\CRUDController;

    /**
     * @extends CRUDController<Customer>
     */
    final class CustomerAdminController extends CRUDController
    {
        protected function preDelete(Request $request, object $object): ?Response
        {
            if ($object->getOrders()->isEmpty()) {
                return null;
            }

            $this->addFlash('vivace_flash_error', 'A customer with orders cannot be deleted.');

            return new RedirectResponse($this->admin->generateObjectUrl('show', $object));
        }
    }

Set the controller with the ``controller`` attribute of the service tag of
the admin, see :doc:`Architecture </reference/architecture>`.

``preDelete()`` only applies to the delete action. The batch action "Delete"
deletes the selected objects in one go, through the model manager, without
calling ``preDelete()`` or the ``preRemove()`` and ``postRemove()`` hooks of
the admin. Remove it for such admins::

    // src/Admin/CustomerAdmin.php

    // ...
    protected function configureBatchActions(array $actions): array
    {
        unset($actions['delete']);

        return $actions;
    }

Running Code Before and After Deleting
--------------------------------------

The admin calls its ``preRemove()`` and ``postRemove()`` methods, and those of
its extensions, around the deletion of a single object. See
:doc:`Saving Hooks </reference/saving_hooks>`.
