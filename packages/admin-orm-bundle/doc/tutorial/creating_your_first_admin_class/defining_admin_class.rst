The Admin Classes
=================

An admin class describes the pages of an entity: the fields of its list, its
filters, its form and its show page. By convention, the admin classes are in
the namespace ``App\Admin``.

PostAdmin
---------

::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use App\Entity\Post;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelType;
    use Vivace\AdminBundle\Show\ShowMapper;
    use Vivace\AdminORMBundle\Filter\DateRangeFilter;

    /**
     * @extends AbstractAdmin<Post>
     */
    final class PostAdmin extends AbstractAdmin
    {
        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->addIdentifier('title')
                ->add('author.name')
                ->add('enabled', null, ['editable' => true])
                ->add('tags')
                ->add('createdAt')
                ->add(ListMapper::NAME_ACTIONS, null, [
                    'actions' => [
                        'show' => [],
                        'edit' => [],
                        'delete' => [],
                    ],
                ]);
        }

        protected function configureDatagridFilters(DatagridMapper $filter): void
        {
            $filter
                ->add('title')
                ->add('author.name')
                ->add('enabled')
                ->add('tags', null, ['field_options' => ['expanded' => true, 'multiple' => true]])
                ->add('createdAt', DateRangeFilter::class);
        }

        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->with('General', ['class' => 'col-md-8'])
                    ->add('title')
                    ->add('abstract', null, ['required' => false])
                    ->add('content')
                ->end()
                ->with('Options', ['class' => 'col-md-4'])
                    ->add('enabled', null, ['required' => false])
                    ->add('tags', ModelType::class, ['expanded' => true, 'multiple' => true, 'required' => false])
                ->end();
        }

        protected function configureShowFields(ShowMapper $show): void
        {
            $show
                ->add('title')
                ->add('author.name')
                ->add('enabled')
                ->add('abstract')
                ->add('content')
                ->add('tags')
                ->add('comments')
                ->add('createdAt');
        }
    }

The bundle guesses the type of each field from the Doctrine mapping: the
``createdAt`` column shows as a date and time and gets a date range filter, the
boolean ``enabled`` a yes or no filter, and the many-to-many ``tags`` a list of
tags in the list and a filter with the tags to choose from. ``author.name``
reaches into the embedded author. :doc:`Configuration </reference/configuration>`
and :doc:`Filters </reference/filter_field_definition>` describe how the types
are guessed.

Register the admin as a service with the tag ``vivace.admin``:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.post:
            class: App\Admin\PostAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Post, manager_type: orm, group: Blog, label: Posts }

``manager_type: orm`` makes VivaceAdminORMBundle the persistence layer of the
admin. That is all the dashboard needs to show the admin.

TagAdmin
--------

::

    // src/Admin/TagAdmin.php
    namespace App\Admin;

    use App\Entity\Tag;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;

    /**
     * @extends AbstractAdmin<Tag>
     */
    final class TagAdmin extends AbstractAdmin
    {
        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->addIdentifier('name')
                ->add('enabled');
        }

        protected function configureDatagridFilters(DatagridMapper $filter): void
        {
            $filter
                ->add('name')
                ->add('posts');
        }

        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('name')
                ->add('enabled', null, ['required' => false]);
        }
    }

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.tag:
            class: App\Admin\TagAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Tag, manager_type: orm, group: Blog, label: Tags }

The filter ``posts`` filters the tags by the posts they belong to, through the
inverse side of the association.

CommentAdmin
------------

::

    // src/Admin/CommentAdmin.php
    namespace App\Admin;

    use App\Entity\Comment;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;
    use Vivace\AdminORMBundle\Filter\ModelFilter;

    /**
     * @extends AbstractAdmin<Comment>
     */
    final class CommentAdmin extends AbstractAdmin
    {
        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->addIdentifier('name')
                ->add('post')
                ->add('email')
                ->add('url')
                ->add('message');
        }

        protected function configureDatagridFilters(DatagridMapper $filter): void
        {
            $filter
                ->add('name')
                ->add('email')
                ->add('message')
                ->add('post', ModelFilter::class, [
                    'field_type' => ModelAutocompleteType::class,
                    'field_options' => ['property' => 'title'],
                ]);
        }

        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('post', ModelAutocompleteType::class, ['property' => 'title'])
                ->add('name')
                ->add('email')
                ->add('url', null, ['required' => false])
                ->add('message');
        }
    }

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.comment:
            class: App\Admin\CommentAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Comment, manager_type: orm, group: Blog, label: Comments }

A blog has many posts, so the comment searches its post while you type instead
of loading all posts into a select box. The autocomplete searches with the
filter ``title`` of the post admin, which PostAdmin has.

Your blog now has an admin with three entities. To go further, see the
:doc:`filters </reference/filter_field_definition>` and the
:doc:`form fields </reference/form_field_definition>` of this bundle, and the
documentation of `VivaceAdminBundle`_ for everything else an admin can do.

.. _`VivaceAdminBundle`: https://github.com/vivace-project/admin-bundle
