Deleting a Group of Fields
==========================

When you extend an admin class, for example the admin of a bundle, you may
want to drop some of its fields. ``remove()`` of the form mapper removes a
single field::

    // src/Admin/CustomerAdmin.php
    namespace App\Admin;

    use Acme\CrmBundle\Admin\CustomerAdmin as BaseCustomerAdmin;
    use Vivace\AdminBundle\Form\FormMapper;

    final class CustomerAdmin extends BaseCustomerAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            parent::configureFormFields($form);

            $form
                ->remove('facebookName')
                ->remove('twitterName')
                ->remove('linkedinUrl');
        }
    }

If these fields are the only ones of a group, for example "Social", the
group stays on the page, empty. ``removeGroup()`` removes the group with all
its fields::

    // src/Admin/CustomerAdmin.php
    protected function configureFormFields(FormMapper $form): void
    {
        parent::configureFormFields($form);

        $form->removeGroup('Social', 'Contact');
    }

The arguments of ``removeGroup()`` are:

#. the name of the group;
#. the name of the tab the group belongs to; without it, the group is looked
   for in the form without tabs (``default``), and a group of a tab is not
   found;
#. whether to remove the tab as well when it has no group left, ``false`` by
   default.

The show mapper has the same methods for the show page, and both mappers have
``removeTab()`` to remove a whole tab.

The same works in an :doc:`extension </reference/extensions>`, which is the
way to change an admin class that is ``final``.
