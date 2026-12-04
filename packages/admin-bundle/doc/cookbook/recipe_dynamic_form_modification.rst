Form Fields That Depend on the Object
=====================================

Forms often differ between the create and the edit page, or depend on the
state of the object: a field that can only be set once, a field that only
makes sense for some objects. ``configureFormFields()`` runs for every form,
so it can decide which fields to add.

``getSubject()`` returns the object of the form: a new object on the create
page, the edited object on the edit page. ``id()`` returns its identifier,
``null`` for an object that is not saved yet. ``isCurrentRoute()`` tells
which page is shown::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use App\Entity\Post;
    use Symfony\Component\Form\Extension\Core\Type\TextareaType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;

    /**
     * @extends AbstractAdmin<Post>
     */
    final class PostAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            // always in the form
            $form->add('description', TextareaType::class);

            $post = $this->getSubject();

            // only for posts that are not saved yet
            if (null === $this->id($post)) {
                $form->add('slug', TextType::class);
            }

            // only on the create page
            if ($this->isCurrentRoute('create')) {
                $form->add('title', TextType::class);
            }

            // only for published posts
            if ($post->isPublished()) {
                $form->add('publishedAt');
            }
        }
    }

``isCurrentRoute()`` also takes the code of another admin as second argument,
for example ``$this->isCurrentRoute('edit', 'admin.blog')`` to check whether
the current page is the edit page of the admin ``admin.blog``. This helps
when the admin is embedded in the form of another one.

The fields depend on the object as it is loaded, before the form is submitted.
For fields that should appear or disappear while the user fills in the form,
use ``ChoiceFieldMaskType`` (see :doc:`/reference/form_types`) or Symfony's
`form events`_.

.. _`form events`: https://symfony.com/doc/current/form/dynamic_form_modification.html
