The Form View
=============

The :doc:`previous chapter </getting_started/creating_an_admin>` showed the
basics. In this chapter and the next ones, you create an admin class for the
more complex ``BlogPost`` model and give its pages a better structure.

Bootstrapping the Admin Class
-----------------------------

The admin class starts like the ``CategoryAdmin``::

    // src/Admin/BlogPostAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;

    final class BlogPostAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            // ... configure $form
        }

        protected function configureListFields(ListMapper $list): void
        {
            // ... configure $list
        }
    }

So does its service definition:

.. code-block:: yaml

    # config/services.yaml
    services:
        # ...

        admin.blog_post:
            class: App\Admin\BlogPostAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\BlogPost, manager_type: orm, label: 'Blog post' }

Configuring the Form Mapper
---------------------------

If you know the `Symfony Form component`_, the ``FormMapper`` looks familiar.
Its ``add()`` method adds a field to the form. The first argument is the name
of the property the field maps to, the second one is the form type (see the
`form types reference`_ of Symfony and the :doc:`form types </reference/form_types>`
of the admin) and the third one holds the options of the form type. Only the
first argument is required: when you leave out the type, the Form component
guesses it, with Doctrine from the mapping of the property.

The ``BlogPost`` model has five properties: ``id``, ``title``, ``body``,
``draft`` and ``category``. The database generates the ``id``, so the form
needs fields for the other four.

The title and the body are a ``TextType`` and a ``TextareaType`` field. The
type guesser turns the boolean ``draft`` property into a checkbox::

    // src/Admin/BlogPostAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\TextareaType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;

    // ...
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('title', TextType::class)
            ->add('body', TextareaType::class)
            ->add('draft')
        ;
    }

The category field refers to another model, which needs another kind of
field.

Adding Fields that Reference Other Models
-----------------------------------------

Using the Entity Type
~~~~~~~~~~~~~~~~~~~~~

The most basic choice is the ``EntityType`` of the Doctrine bridge. It renders
a choice field with the available entities as choices::

    // src/Admin/BlogPostAdmin.php
    use App\Entity\Category;
    use Symfony\Bridge\Doctrine\Form\Type\EntityType;

    // ...
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            // ...
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
            ])
        ;
    }

As each blog post has only one category, the field renders as a select list.
To add a category that does not exist yet, the user has to leave the form and
go to the category admin.

Using the Model Type
~~~~~~~~~~~~~~~~~~~~

The :ref:`ModelType <field-types-model>` of the admin also renders a choice
field, but it adds a button that opens the create form of the category admin in
a dialog. The new category is selected right away::

    // src/Admin/BlogPostAdmin.php
    use Vivace\AdminBundle\Form\Type\ModelType;

    // ...
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            // ...
            ->add('category', ModelType::class, [
                'property' => 'name',
            ])
        ;
    }

The admin takes the class of the choices from the mapping of the association,
so you don't pass the ``class`` option. ``property`` names the property shown
as the label of each choice; without it, the category needs a ``__toString()``
method.

.. _Groups and Tabs:

Using Groups and Tabs
---------------------

Using Groups
~~~~~~~~~~~~

All fields are now in one box. With four fields that is still usable, but
larger forms quickly become hard to read. The form mapper groups fields into
boxes with the ``with()`` method, which you close with ``end()``.

For instance, the title and the body can belong to the group "Content" and
the draft flag and the category to the group "Meta data"::

    // src/Admin/BlogPostAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\TextareaType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Form\Type\ModelType;

    // ...
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->with('Content')
                ->add('title', TextType::class)
                ->add('body', TextareaType::class)
            ->end()
            ->with('Meta data')
                ->add('draft')
                ->add('category', ModelType::class, [
                    'property' => 'name',
                ])
            ->end()
        ;
    }

The first argument is the name of the group, which is also its label. The
second one is an array of options. For instance, the ``class`` option sets the
CSS classes of the group, so you can place two groups side by side::

    // src/Admin/BlogPostAdmin.php

    // ...
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->with('Content', ['class' => 'col-md-9'])
                // ...
            ->end()
            ->with('Meta data', ['class' => 'col-md-3'])
                // ...
            ->end()
        ;
    }

``col-md-9`` and ``col-md-3`` are classes of the Bootstrap grid. The
:doc:`create and edit actions </reference/action_create_edit>` describe all
group options.

Using Tabs
~~~~~~~~~~

For even larger forms, put the groups into tabs with the ``tab()`` method,
which you close with ``end()`` as well::

    // src/Admin/BlogPostAdmin.php

    // ...
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->tab('Post')
                ->with('Content', ['class' => 'col-md-9'])
                    // ...
                ->end()
                ->with('Meta data', ['class' => 'col-md-3'])
                    // ...
                ->end()
            ->end()

            ->tab('Publish Options')
                // ...
            ->end()
        ;
    }

Creating a Blog Post
--------------------

The form is ready, so create a post. After pressing "Create", you see a
message like ``Item "App\Entity\BlogPost:00000000000001c70000000000000000" has
been successfully created.``

The class name and the hexadecimal number are the default string
representation of an object in the admin, used when the object has no
``__toString()`` method. Define a ``toString()`` method in the admin class to
change it. It receives the object as its argument::

    // src/Admin/BlogPostAdmin.php
    use App\Entity\BlogPost;

    final class BlogPostAdmin extends AbstractAdmin
    {
        public function toString(object $object): string
        {
            return $object instanceof BlogPost ? (string) $object->getTitle() : 'Blog post';
        }

        // ...
    }

.. note::

    The method is ``toString()`` of the admin class, not the PHP method
    ``__toString()``. The admin uses it in messages, page titles and
    breadcrumbs.

Round Up
--------

In this chapter, you created a form with groups and tabs and a field that
refers to another model. In the :doc:`next chapter </getting_started/the_list_view>`,
you'll configure the list and its filters.

.. _`Symfony Form component`: https://symfony.com/doc/current/forms.html
.. _`form types reference`: https://symfony.com/doc/current/reference/forms/types.html
