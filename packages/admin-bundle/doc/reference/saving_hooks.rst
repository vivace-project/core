Saving Hooks
============

When the admin saves or deletes an object, it calls methods of the admin class
before and after the persistence layer does its work. Override them to run
your own code at these moments:

* new object: ``preValidate($object)``, ``prePersist($object)``,
  ``postPersist($object)``;
* edited object: ``preValidate($object)``, ``preUpdate($object)``,
  ``postUpdate($object)``;
* deleted object: ``preRemove($object)``, ``postRemove($object)``.

``preValidate()`` runs when the form has been submitted, before the validator
checks the object. The ``pre*()`` methods run before the model manager saves or
deletes the object, the ``post*()`` methods afterwards. After the method of
the admin class, the admin calls the method of the same name of each of its
:doc:`extensions </reference/extensions>`, and the bundle dispatches a
:doc:`persistence event </reference/events>` for each of them except
``preValidate()``.

The update hooks run whenever the edit form is submitted and valid, whether
or not the user changed something. This differs from the ``preUpdate`` and
``postUpdate`` events of the Doctrine ORM: if you submit an edit form without
changing any value, Doctrine has nothing to update and doesn't fire its
events for the entity, but the ``preUpdate()`` and ``postUpdate()`` methods
of the admin class are called. You can use this to your advantage.

.. note::

    When one admin is embedded in the form of another, for example with
    ``AdminType`` or ``CollectionType``, only the hooks of the outer admin
    run, not those of the embedded one.

.. note::

    The batch action "Delete" deletes the selected objects through the model
    manager without calling ``preRemove()`` and ``postRemove()``.

Example: Hashing a Password
---------------------------

A user admin has to hash the password the administrator typed in before the
user is saved. The ``prePersist()`` and ``preUpdate()`` hooks do this::

    // src/Admin/UserAdmin.php
    namespace App\Admin;

    use App\Entity\User;
    use Symfony\Component\Form\Extension\Core\Type\EmailType;
    use Symfony\Component\Form\Extension\Core\Type\PasswordType;
    use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;

    /**
     * @extends AbstractAdmin<User>
     */
    final class UserAdmin extends AbstractAdmin
    {
        public function __construct(
            private readonly UserPasswordHasherInterface $passwordHasher,
        ) {
            parent::__construct();
        }

        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('username')
                ->add('email', EmailType::class)
                // not mapped to the password column: the hook hashes it
                ->add('plainPassword', PasswordType::class, ['required' => false])
            ;
        }

        protected function prePersist(object $object): void
        {
            $this->hashPassword($object);
        }

        protected function preUpdate(object $object): void
        {
            $this->hashPassword($object);
        }

        private function hashPassword(User $user): void
        {
            $plainPassword = $user->getPlainPassword();
            if (null === $plainPassword || '' === $plainPassword) {
                return;
            }

            $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));
        }
    }

Here ``plainPassword`` is a property of the ``User`` class that Doctrine does
not map. Because the update hooks run on every valid submission, the password
is hashed even though Doctrine sees no change in a mapped field.

Hooking into the Controller
---------------------------

The hooks of the admin class can't stop an action: when ``preRemove()`` runs,
the object will be deleted. To interrupt an action, use the hooks of the
controller. If you write a controller that extends ``CRUDController`` (see
:doc:`Architecture </reference/architecture>`), you can override these
methods:

* new object: ``preCreate(Request $request, object $object)``
* edited object: ``preEdit(Request $request, object $object)``
* deleted object: ``preDelete(Request $request, object $object)``
* shown object: ``preShow(Request $request, object $object)``
* list: ``preList(Request $request)``

The controller calls them after it has checked the access and loaded the
object, before it handles the form or deletes the object. If they return a
``Response``, the controller returns it instead of continuing the action; if
they return ``null``, the action continues.

For example, to prohibit the deletion of some objects, check them in
``preDelete()`` and redirect to the show page of the object, as shown in
:doc:`The Delete Action </reference/action_delete>`.
