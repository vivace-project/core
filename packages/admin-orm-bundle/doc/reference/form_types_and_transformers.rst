Form Types and Data Transformers
================================

VivaceAdminBundle and `Vivace Form Extensions`_ ship form types and data
transformers for the fields of an admin. They work with any persistence layer;
with this bundle, their model manager is the one of Doctrine ORM. The
documentation of `VivaceAdminBundle`_ describes all their options.

Form Types
----------

* ``Vivace\AdminBundle\Form\Type\AdminType``: embeds the form of the admin of
  a related entity (a one-to-one or many-to-one association);
* ``Vivace\Form\Type\CollectionType``: works like Symfony's ``CollectionType``
  for the elements of a one-to-many association, with a form of their admin for
  each element and a checkbox to delete an element, see
  :doc:`Form Fields </reference/form_field_definition>`;
* ``Vivace\AdminBundle\Form\Type\ModelType``: works like Symfony's
  ``EntityType``, but loads the entities through the model manager of the
  admin;
* ``Vivace\AdminBundle\Form\Type\ModelListType`` and
  ``Vivace\AdminBundle\Form\Type\ModelAutocompleteType``: choose a related
  entity from the list of its admin, or search it while typing;
* ``Vivace\Form\Type\ImmutableArrayType``: edits an array with a fixed set of
  keys, such as an array of settings.

Editing an Array of Settings
~~~~~~~~~~~~~~~~~~~~~~~~~~~~

Say an entity keeps its settings in an array::

    // src/Entity/Page.php
    namespace App\Entity;

    use Doctrine\DBAL\Types\Types;
    use Doctrine\ORM\Mapping as ORM;

    #[ORM\Entity]
    class Page
    {
        // ...

        #[ORM\Column(type: Types::JSON)]
        private array $settings = [
            'content' => 'default content',
            'public' => true,
            'type' => 1,
        ];
    }

``ImmutableArrayType`` edits its keys with a form field each. The option
``keys`` lists them as name, form type and options of the form type::

    // src/Admin/PageAdmin.php
    namespace App\Admin;

    use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
    use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
    use Symfony\Component\Form\Extension\Core\Type\TextareaType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\Form\Type\ImmutableArrayType;

    final class PageAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('enabled')
                ->add('settings', ImmutableArrayType::class, [
                    'keys' => [
                        ['content', TextareaType::class, []],
                        ['public', CheckboxType::class, ['required' => false]],
                        ['type', ChoiceType::class, ['choices' => ['Type 1' => 1, 'Type 2' => 2]]],
                    ],
                ]);
        }
    }

The form shows one field for each key, in the order of ``keys``. Keys of the
array that are not listed keep their value.

Data Transformers
-----------------

The form types of the admin turn entities into the values of a form and back
with these transformers of the namespace
``Vivace\AdminBundle\Form\DataTransformer``:

* ``ArrayToModelTransformer``: turns the submitted array of an embedded form
  into an entity (used by ``AdminType``);
* ``ModelsToArrayTransformer``: turns a collection of entities into the list of
  their identifiers and back (used by ``ModelType`` with ``multiple``);
* ``ModelToIdTransformer``: turns an entity into its identifier and back (used
  by ``ModelType``, ``ModelListType`` and ``ModelReferenceType``);
* ``ModelToIdPropertyTransformer``: turns entities into their identifier and
  label and back (used by ``ModelAutocompleteType``).

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
.. _`Vivace Form Extensions`: https://github.com/vivace-project/form-extensions
