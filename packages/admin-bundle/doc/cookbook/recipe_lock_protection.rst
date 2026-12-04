Lock Protection
===============

When two users edit the same object at the same time, the one who saves last
overwrites the changes of the other without noticing:

#. Alice opens the edit page of a product.
#. Bob opens the edit page of the same product.
#. Alice changes the price and saves.
#. Bob changes the description and saves, with the old price of his page.

Lock protection prevents the lost update in step 4. It uses Doctrine's
optimistic locking: the edit page remembers the version of the object, and
saving fails if the object has a newer version in the meantime. Bob then sees
an error message with a link that reloads the page, and enters his change
again.

Enabling Lock Protection
------------------------

Turn it on in the configuration:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            lock_protection: true

Then give every entity you want to protect a version field, a column that
Doctrine increments on every update::

    // src/Entity/Product.php
    namespace App\Entity;

    use Doctrine\ORM\Mapping as ORM;

    #[ORM\Entity]
    class Product
    {
        // ...

        #[ORM\Version]
        #[ORM\Column]
        private int $version = 1;
    }

Entities without a version field are saved as before. Lock protection needs a
model manager that supports locking; ``vivace-project/admin-orm-bundle`` does.
See the Doctrine documentation on `optimistic locking`_ for the details.

Locking a Record While It Is Edited
-----------------------------------

Lock protection detects the conflict when the second user saves, so that user
loses the time spent on the form. ``vivace-project/admin-lock-bundle`` avoids
the conflict instead: it locks a record while someone has its edit page open.
A second user sees the form disabled, with who is editing the record and
since when, and the form opens by itself once the first user is done.
Deleting, inline editing and batch actions leave a locked record alone as
well. The lock lives in a cache pool, not in the database, and the bundle is
an admin extension that you enable per admin (it requires PHP 8.4):

.. code-block:: terminal

    $ composer require vivace-project/admin-lock-bundle

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        extensions:
            vivace_admin_lock.admin_extension:
                admins:
                    - admin.product
                    - admin.order

Both work together: the lock bundle keeps users apart while they edit,
optimistic locking still protects against changes made elsewhere, for
example by an import. See the `README of the lock bundle`_ for its
configuration.

.. _`optimistic locking`: https://www.doctrine-project.org/projects/doctrine-orm/en/current/reference/transactions-and-concurrency.html#optimistic-locking
.. _`README of the lock bundle`: https://github.com/vivace-project/admin-lock-bundle
