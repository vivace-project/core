Domain Objects Without Setters
==============================

The forms of the admin write the submitted values into the object with its
setters, like any Symfony form. Entities that are designed around their
domain often have no setters: they get their required values in the
constructor and change through methods such as ``rename()`` or
``changeDescription()``. Symfony's form component handles this with a *data
mapper*, which decides how the values get from the object into the fields and
back.

The Entity
----------

The example entity requires a name in its constructor; afterwards only the
description can change::

    // src/Entity/Example.php
    namespace App\Entity;

    use Doctrine\ORM\Mapping as ORM;

    #[ORM\Entity]
    class Example
    {
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        private ?int $id = null;

        public function __construct(
            #[ORM\Column]
            private string $name,
            #[ORM\Column(type: 'text')]
            private string $description,
        ) {
        }

        public function getId(): ?int
        {
            return $this->id;
        }

        public function getName(): string
        {
            return $this->name;
        }

        public function getDescription(): string
        {
            return $this->description;
        }

        public function changeDescription(string $description): void
        {
            $this->description = $description;
        }
    }

The Data Mapper
---------------

The data mapper implements ``Symfony\Component\Form\DataMapperInterface``.
``mapDataToForms()`` fills the fields from the object, ``mapFormsToData()``
writes the submitted values back. For a new object, it creates the object
with its constructor::

    // src/Form/DataMapper/ExampleDataMapper.php
    namespace App\Form\DataMapper;

    use App\Entity\Example;
    use Symfony\Component\Form\DataMapperInterface;
    use Symfony\Component\Form\FormInterface;

    final class ExampleDataMapper implements DataMapperInterface
    {
        public function mapDataToForms(mixed $viewData, \Traversable $forms): void
        {
            // the empty object of the create page has no values yet
            if (!$viewData instanceof Example || null === $viewData->getId()) {
                return;
            }

            /** @var FormInterface[] $forms */
            $forms = iterator_to_array($forms);
            $forms['name']->setData($viewData->getName());
            $forms['description']->setData($viewData->getDescription());
        }

        public function mapFormsToData(\Traversable $forms, mixed &$viewData): void
        {
            /** @var FormInterface[] $forms */
            $forms = iterator_to_array($forms);

            if (!$viewData instanceof Example || null === $viewData->getId()) {
                $viewData = new Example(
                    (string) $forms['name']->getData(),
                    (string) $forms['description']->getData(),
                );

                return;
            }

            $viewData->changeDescription((string) $forms['description']->getData());
        }
    }

On the create page, the admin starts with an object that it creates without
calling the constructor, because the constructor requires arguments. Its
properties without a default value are not initialized, so the mapper must not
read them: that is why ``mapDataToForms()`` returns early for an object
without an identifier. ``mapFormsToData()`` replaces that object with one
created by the constructor, and the admin saves the replacement.

The Admin
---------

Set the data mapper on the form builder of the admin, after the fields::

    // src/Admin/ExampleAdmin.php
    namespace App\Admin;

    use App\Entity\Example;
    use App\Form\DataMapper\ExampleDataMapper;
    use Symfony\Component\Form\Extension\Core\Type\TextareaType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;

    /**
     * @extends AbstractAdmin<Example>
     */
    final class ExampleAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('name', null, [
                    // the name cannot change after the creation
                    'disabled' => $this->isCurrentRoute('edit'),
                ])
                ->add('description', TextareaType::class);

            $form->getFormBuilder()->setDataMapper(new ExampleDataMapper());
        }
    }

A disabled field is not submitted, so on the edit page the mapper does not
get a new name; it only changes the description. The article
`Value Objects in Symfony Forms`_ explains data mappers in more depth.

.. _`Value Objects in Symfony Forms`: https://web.archive.org/web/20230208170900/https://webmozart.io/blog/2015/09/09/value-objects-in-symfony-forms/
