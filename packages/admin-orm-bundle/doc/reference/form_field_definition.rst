Form Fields
===========

You define the form of an admin in its ``configureFormFields()`` method. Most
of it is the work of VivaceAdminBundle and Symfony's form component; this page
covers what matters for Doctrine entities: associations and collections. The
form types themselves are described in the documentation of
`VivaceAdminBundle`_.

Example
-------

::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelListType;

    final class PostAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('author', ModelListType::class)
                ->add('enabled', null, ['required' => false])
                // a help text with Symfony's "help" option
                ->add('title', null, ['help' => 'help_post_title'])
                ->add('abstract', null, ['required' => false])
                ->add('content');
        }
    }

When you pass ``null`` as type, Symfony's form type guessers choose it from
the Doctrine mapping and the validation constraints of the property. An
association becomes Symfony's ``EntityType``; the form types of the admin
described below do more for associations.

.. note::

    Symfony makes every field required by default, and browsers check
    required fields before they send the form. Set ``'required' => false`` on
    fields that may stay empty, a checkbox in particular.

Many-to-One and One-to-One Associations
---------------------------------------

If many posts belong to one user, the form of a post has a field for its user.
VivaceAdminBundle offers several form types for such a field, all in the
namespace ``Vivace\AdminBundle\Form\Type``:

* ``ModelType``: a select box with the entities, and a button to create a new
  one in a dialog;
* ``ModelListType``: the selected entity as a short description, with buttons
  to choose one from the list of its admin in a dialog, to create, edit or
  remove it;
* ``ModelAutocompleteType``: a select box that searches the entities while you
  type. It needs the option ``property``, and the admin of the target class
  must have a filter on that property;
* ``AdminType``: the form of the related entity, embedded in this form.

These types need an admin for the target class: they use its routes, its
list and its form.

::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use App\Entity\Comment;
    use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelListType;
    use Vivace\AdminBundle\Form\Type\ModelType;

    final class PostAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->with('General')
                    ->add('enabled', null, ['required' => false])
                    ->add('author', ModelListType::class, [
                        'btn_add' => 'Add author',        // a label of your own
                        'btn_list' => 'button.list',      // which is translated
                        'btn_delete' => false,            // or no button at all
                        'btn_translation_domain' => 'admin',
                    ], [
                        'placeholder' => 'No author selected',
                    ])
                    ->add('title')
                    ->add('abstract')
                    ->add('content')
                ->end()
                ->with('Tags')
                    ->add('tags', ModelType::class, ['expanded' => true, 'multiple' => true])
                ->end()
                ->with('Options', ['collapsed' => true])
                    ->add('commentsCloseAt')
                    ->add('commentsEnabled', null, ['required' => false])
                    ->add('commentsDefaultStatus', ChoiceType::class, [
                        'choices' => Comment::getStatusList(),
                    ])
                ->end();
        }
    }

The ``btn_*`` options of ``ModelListType`` (``btn_add``, ``btn_edit``,
``btn_list``, ``btn_delete``) set the label of a button, which is translated
in the domain ``btn_translation_domain`` (default: ``VivaceAdminBundle``), or
hide it with ``false``.

Short Object Placeholder
~~~~~~~~~~~~~~~~~~~~~~~~

``ModelListType`` represents the selected entity by a short description. When
no entity is selected, it shows a placeholder, "No selection" by default. The
field description option ``placeholder`` (the fourth argument of ``add()``)
replaces it::

    // src/Admin/PostAdmin.php
    $form->add('author', ModelListType::class, [], [
        'placeholder' => 'No author selected',
    ]);

The placeholder is translated in the domain ``VivaceAdminBundle``.

One-to-Many Associations
------------------------

A gallery with many images, an order with many items: such a collection is
edited with ``Vivace\Form\Type\CollectionType``. Each element of the collection
gets the form of the admin of its class. These field description options (the
fourth argument of ``add()``) control the rendering:

* ``edit``: ``inline`` edits the elements in the form and adds new rows in
  place; with ``standard`` (the default), the "Add new" button creates a new
  element in a dialog;
* ``inline``: ``table`` renders the elements as rows of a table; any other
  value renders the elements one below the other, each with the form groups of
  its admin as tabs;
* ``sortable``: the name of a position field of the elements. The rows can
  then be sorted by drag and drop, which updates that field;
* ``limit``: the maximum number of elements. The "Add new" button disappears
  when it is reached;
* ``admin_code``: the code of the admin for the elements, if their class has
  more than one admin.

::

    // src/Admin/GalleryAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\Form\Type\CollectionType;

    final class GalleryAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('name')
                ->add('enabled')
                ->add('galleryItems', CollectionType::class, [
                    'by_reference' => false,
                ], [
                    'edit' => 'inline',
                    'inline' => 'table',
                    'sortable' => 'position',
                    'limit' => 3,
                ]);
        }
    }

With ``'by_reference' => false``, the form calls the adder and remover of the
collection (``addGalleryItem()``, ``removeGalleryItem()``). They must set and
unset the owning side of the association (``$item->setGallery($this)``), and
the association needs ``cascade: ['persist']`` so that new elements are saved,
and ``orphanRemoval: true`` so that removed ones are deleted; see
:doc:`Troubleshooting </reference/troubleshootings>`.

The admin of the elements renders its own form fields in each row, the position
field too. To hide it, add it to the admin of the elements as a hidden field
with the attribute ``hidden``, which also hides its column in an inline
table::

    // src/Admin/GalleryItemAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\HiddenType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('image')
            ->add('position', HiddenType::class, ['attr' => ['hidden' => true]]);
    }

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
