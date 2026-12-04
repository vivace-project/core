Creating an Admin
=================

The :doc:`previous chapter </getting_started/installation>` set up the admin
in your application. In this chapter, you tell the admin how to manage one of
your models.

Step 0: Create a Model
----------------------

The rest of this guide uses two Doctrine entities, ``BlogPost`` and
``Category``::

    // src/Entity/BlogPost.php
    namespace App\Entity;

    use Doctrine\DBAL\Types\Types;
    use Doctrine\ORM\Mapping as ORM;

    #[ORM\Entity]
    class BlogPost
    {
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        private ?int $id = null;

        #[ORM\Column(type: Types::STRING)]
        private ?string $title = null;

        #[ORM\Column(type: Types::TEXT)]
        private ?string $body = null;

        #[ORM\Column(type: Types::BOOLEAN)]
        private bool $draft = false;

        #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'blogPosts')]
        private ?Category $category = null;

        // ... getters and setters
    }

.. code-block:: php

    // src/Entity/Category.php
    namespace App\Entity;

    use Doctrine\Common\Collections\ArrayCollection;
    use Doctrine\Common\Collections\Collection;
    use Doctrine\DBAL\Types\Types;
    use Doctrine\ORM\Mapping as ORM;

    #[ORM\Entity]
    class Category
    {
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        private ?int $id = null;

        #[ORM\Column(type: Types::STRING)]
        private ?string $name = null;

        /** @var Collection<int, BlogPost> */
        #[ORM\OneToMany(targetEntity: BlogPost::class, mappedBy: 'category')]
        private Collection $blogPosts;

        public function __construct()
        {
            $this->blogPosts = new ArrayCollection();
        }

        // ... getters and setters
    }

Then create the database tables, for example with `Doctrine Migrations`_:

.. code-block:: terminal

    $ php bin/console make:migration
    $ php bin/console doctrine:migrations:migrate

Step 1: Create an Admin Class
-----------------------------

The admin relies on admin classes to know which models it manages and how.
An admin class decides which fields the list shows, which filters it offers,
what the form to create and edit an object looks like and which fields the
show page displays. Each model has its own admin class.

Create one for the ``Category`` entity by extending
``Vivace\AdminBundle\Admin\AbstractAdmin``::

    // src/Admin/CategoryAdmin.php
    namespace App\Admin;

    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridMapper;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Show\ShowMapper;

    final class CategoryAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form->add('name', TextType::class);
        }

        protected function configureDatagridFilters(DatagridMapper $datagrid): void
        {
            $datagrid->add('name');
        }

        protected function configureListFields(ListMapper $list): void
        {
            $list->addIdentifier('name');
        }

        protected function configureShowFields(ShowMapper $show): void
        {
            $show->add('name');
        }
    }

Each method configures one part of the admin:

``configureFormFields()``
    The fields of the form on the create and edit pages. The ``FormMapper``
    works like the ``FormBuilder`` of the Symfony Form component.
``configureDatagridFilters()``
    The filters of the list.
``configureListFields()``
    The columns of the list. ``addIdentifier()`` adds a column whose value
    links to the show page of the object.
``configureShowFields()``
    The fields of the show page.

This is the most basic admin class. The following chapters and the reference
show what else you can configure.

Step 2: Register the Admin Class
--------------------------------

The bundle finds admin classes through their service tag. Define a service for
the admin class and tag it with ``vivace.admin``:

.. code-block:: yaml

    # config/services.yaml
    services:
        # ...

        admin.category:
            class: App\Admin\CategoryAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Category, manager_type: orm, label: Category }

The tag takes these attributes:

``model_class``
    The class of the model the admin manages, here ``App\Entity\Category``.
    Required.
``manager_type``
    The storage bundle that manages the model: ``orm`` for
    ``vivace-project/admin-orm-bundle``. Required.
``label``
    The name of the admin in the menu, the dashboard and the breadcrumbs.
``group`` (optional)
    The menu group the admin belongs to (default: ``default``).
``controller`` (optional)
    The controller of the admin, if you extend the default
    ``Vivace\AdminBundle\Controller\CRUDController``.
``code`` (optional)
    The code of the admin (default: the service id). Other parts of the admin
    refer to an admin by its code, and the role security handler builds its
    role names from it (``ROLE_ADMIN_CATEGORY_LIST`` for ``admin.category``).

The :doc:`architecture chapter </reference/architecture>` lists all tag
attributes. A compiler pass of the bundle turns them into the method calls
the admin class needs, so you rarely have to write any.

.. tip::

    If you install ``symfony/maker-bundle``, the command ``make:vivace:admin``
    generates an admin class and its service definition for a model; see
    :doc:`Console Commands </reference/console>`.

Using Autoconfiguration
~~~~~~~~~~~~~~~~~~~~~~~

If your services are autoconfigured (``autoconfigure: true`` in
``config/services.yaml``, the default of Symfony applications), you can put
the tag on the class instead, with the ``AutoconfigureTag`` attribute of
Symfony::

    // src/Admin/CategoryAdmin.php
    namespace App\Admin;

    use App\Entity\Category;
    use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
    use Vivace\AdminBundle\Admin\AbstractAdmin;

    #[AutoconfigureTag('vivace.admin', [
        'code' => 'admin.category',
        'model_class' => Category::class,
        'manager_type' => 'orm',
        'label' => 'Category',
    ])]
    final class CategoryAdmin extends AbstractAdmin
    {
        // ...
    }

The service id is then the class name. Set the ``code`` attribute, so that the
code of the admin (and the role names derived from it) stays short and does
not change when you move the class.

The constructor of the admin class can receive services like any other
autowired service. If you add a constructor, call the constructor of the parent
class without arguments.

View the Category Admin
-----------------------

The routes of the new admin exist right away: the route loader you imported in
the :doc:`previous chapter </getting_started/installation>` generates them from
the registered admins. Open ``/admin/dashboard`` again: the dashboard and the
menu now show the "Category" admin in the group "default", with links to its
list and its create page.

Add some categories, like "Symfony" and "Doctrine". In the next chapters, you
create an admin for the ``BlogPost`` entity and learn more about admin
classes.

.. note::

    If you see keys like ``link_add`` instead of labels, the translator is not
    enabled; see :doc:`Installation </getting_started/installation>`.

In the :doc:`next chapter </getting_started/the_form_view>`, you'll look at
the form view.

.. _`Doctrine Migrations`: https://symfony.com/bundles/DoctrineMigrationsBundle/current/index.html
