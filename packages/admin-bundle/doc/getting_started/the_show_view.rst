The Show View
=============

The admin can now create, edit and list blog posts and categories. The show
view displays the details of one object without a form. This chapter
configures it.

The title in the list links to the show page of a post, but the page is still
empty: the admin doesn't know which fields to show.

Configuring the Show Mapper
---------------------------

If you know the ``FormMapper`` and the ``ListMapper``, the ``ShowMapper``
looks familiar::

    // src/Admin/BlogPostAdmin.php
    use Vivace\AdminBundle\Show\ShowMapper;

    // ...
    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            ->add('id')
            ->add('title')
            ->add('body')
            ->add('draft')
            ->add('category.name')
        ;
    }

Like in the list, the admin guesses the type of each field from its mapping.
As soon as the admin has show fields, the edit page gets a "Show" button as
well.

Using Groups and Tabs
---------------------

Like the ``FormMapper``, the ``ShowMapper`` groups fields with ``with()`` and
puts groups into tabs with ``tab()``::

    // src/Admin/BlogPostAdmin.php

    // ...
    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            ->tab('Post')
                ->with('Content', ['class' => 'col-md-9'])
                    ->add('title')
                    ->add('body')
                ->end()
                ->with('Meta data', ['class' => 'col-md-3'])
                    ->add('draft')
                    ->add('category.name')
                ->end()
            ->end()

            ->tab('Publish Options')
                // ...
            ->end()
        ;
    }

Round Up
--------

You've learned how to create forms, how to configure the list with its
filters and how to display the details of an object. That covers the
basics. Continue with the reference, for example:

* :doc:`Customizing the Dashboard </reference/dashboard>`
* :doc:`Configuring the Security </reference/security>`
* :doc:`Exporting Lists </reference/action_export>`
* :doc:`Adding a Preview Page </reference/preview_mode>`
