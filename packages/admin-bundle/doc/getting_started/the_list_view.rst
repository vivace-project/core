The List View
=============

The blog post admin can create and edit posts, but its list is not useful yet.
This chapter configures the list view and its filters.

If you created some posts and open ``/admin/app/blogpost/list``, you see rows
with nothing but a checkbox in them. The list is not empty: the admin just
doesn't know which fields to show yet. (The checkbox selects a row for the
:doc:`batch actions </reference/batch_actions>`.)

Configuring the List Mapper
---------------------------

Defining Fields
~~~~~~~~~~~~~~~

Add the fields you want to see on the list page in ``configureListFields()``::

    // src/Admin/BlogPostAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\ListMapper;

    final class BlogPostAdmin extends AbstractAdmin
    {
        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->add('title')
                ->add('draft')
            ;
        }

        // ...
    }

The list now shows the blog posts. The admin guesses the type of each field
from its mapping and renders the value accordingly: the boolean ``draft``
field, for instance, shows a green "yes" or a red "no" label. Users can sort
the list by clicking the header of a column that maps to a database column.

Defining the Identifier Fields
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

There is no link from the list to the posts yet. Columns whose values link to
the object are called identifier fields. Add the title as an identifier field
with ``addIdentifier()`` instead of ``add()``::

    // src/Admin/BlogPostAdmin.php

    // ...
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('title')
            ->add('draft')
        ;
    }

The title now links to the show page of the post. The option
``default_admin_route`` of the :doc:`configuration </reference/configuration>`
changes the page the identifier fields link to, for example to ``edit``.

Adding Actions
~~~~~~~~~~~~~~

To give each row buttons for its actions, add the special field
``ListMapper::NAME_ACTIONS`` and list the actions you want::

    // src/Admin/BlogPostAdmin.php

    // ...
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('title')
            ->add('draft')
            ->add(ListMapper::NAME_ACTIONS, null, [
                'actions' => [
                    'show' => [],
                    'edit' => [],
                    'delete' => [],
                ],
            ])
        ;
    }

A button only appears if the user may perform its action on the object.

Displaying Other Models
~~~~~~~~~~~~~~~~~~~~~~~

To show the category of each post, refer to a property of the related model
with the dot notation. ``category.name`` shows the ``name`` property of the
category::

    // src/Admin/BlogPostAdmin.php

    // ...
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('title')
            ->add('category.name')
            ->add('draft')
            // ...
        ;
    }

You can also add the ``category`` field itself. The list then links each value
to the show page of the category, if its admin has one. To render the
category as text, the field needs the ``associated_property`` option, or the
``Category`` class a ``__toString()`` method::

    // src/Admin/BlogPostAdmin.php

    // ...
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('title')
            ->add('category', null, [
                'associated_property' => 'name',
            ])
            // ...
        ;
    }

Adding Filters
--------------

Basic Filters
~~~~~~~~~~~~~

After a while, a successful blog has many posts, and finding the one to edit
takes long. Filters help: configure them in ``configureDatagridFilters()``.
To filter the posts by title, add the ``title`` filter::

    // src/Admin/BlogPostAdmin.php
    use Vivace\AdminBundle\Datagrid\DatagridMapper;

    // ...
    protected function configureDatagridFilters(DatagridMapper $datagrid): void
    {
        $datagrid->add('title');
    }

The list page now offers a filter with a text field for the title.

Filtering by Category
~~~~~~~~~~~~~~~~~~~~~

The ``add()`` method of the datagrid mapper has four arguments::

    public function add(
        string $name,
        ?string $type = null,
        array $filterOptions = [],
        array $fieldDescriptionOptions = [],
    ): self

The second argument is the filter class. Without it, the storage bundle
guesses the filter from the mapping of the property. For the ``category``
association, it picks a filter that shows the categories in an
``EntityType`` field. The ``field_type`` and ``field_options`` filter options
configure that field; here, ``choice_label`` shows the name of each
category::

    // src/Admin/BlogPostAdmin.php

    // ...
    protected function configureDatagridFilters(DatagridMapper $datagrid): void
    {
        $datagrid
            ->add('title')
            ->add('category', null, [
                'field_options' => [
                    'choice_label' => 'name',
                ],
            ])
        ;
    }

The filter now offers a list of all categories to filter the posts by.

Round Up
--------

In this chapter, you configured the columns, the links and the actions of the
list and added filters to it. In the :doc:`next chapter </getting_started/the_show_view>`,
you'll configure the show view.
