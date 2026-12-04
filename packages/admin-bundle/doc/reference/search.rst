Search
======

The admin comes with a global search: a search form in the sidebar that
searches all admins at once. The results page (``/admin/search?q=...``)
shows a box for each admin of the dashboard groups, with the number of
matches and up to ten results. Each result links to its object. The box also
shows the labels of the filters the search used; each one links to the list
of the admin, filtered by the search term in that filter.

How the Search Works
--------------------

For each admin, the search uses the filters of its list. It takes the filters
that implement ``Vivace\AdminBundle\Search\SearchableFilterInterface`` and
whose ``isSearchEnabled()`` method returns ``true``, gives each of them the
search term and combines them with ``OR``. An admin without such a filter
gets no results.

In ``vivace-project/admin-orm-bundle``, two filters are searchable:

* ``Vivace\AdminORMBundle\Filter\StringFilter``, which the bundle guesses for
  string properties, takes part in the search by default;
* ``Vivace\AdminORMBundle\Filter\UidFilter`` only when you enable it.

The ``global_search`` option of the filter switches it on or off::

    // src/Admin/CustomerAdmin.php
    use Vivace\AdminBundle\Datagrid\DatagridMapper;
    use Vivace\AdminORMBundle\Filter\UidFilter;

    // ...
    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter
            ->add('name')
            // filters the list, but is not used by the global search
            ->add('postalCode', null, ['global_search' => false])
            // a UidFilter, used by the global search as well
            ->add('uuid', UidFilter::class, ['global_search' => true])
        ;
    }

.. note::

    A ``StringFilter`` searches with ``LIKE '%term%'``, and the search
    combines all searchable filters of an admin with ``OR``. With many
    objects, this query can be slow. Leave out the filters you don't need for
    the search, or the admins.

The search covers the admins in the groups of the dashboard and the menu.
Admins whose service tag sets ``show_in_dashboard: false``, and admins the
user may neither list nor create objects in, have no box.

Disabling the Search
--------------------

To leave out a whole admin, set the attribute ``global_search`` of its service
tag to ``false``:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.post:
            class: App\Admin\PostAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Post, manager_type: orm, label: Post, global_search: false }

To remove the search form from the sidebar, set the option ``search`` to
``false``:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        search: false

Customization
-------------

Configuring the Search Templates
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

The search page uses the template ``@VivaceAdmin/Core/search.html.twig``.
It renders the box of each admin with the block ``vivace.admin.block.search_result``,
whose template is ``@VivaceAdmin/Block/block_search_result.html.twig``. You
can replace both templates in the configuration:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            search: 'admin/search.html.twig'
            search_result_block: 'admin/block_search_result.html.twig'

The block uses the global template of the configuration for every admin; a
``search_result_block`` template set for a single admin has no effect.

Configuring the Link of the Results
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

Each result links to the show page of its object. If the admin has no show
page or the user may not view the object, the result is plain text. The
option ``global_search.admin_route`` chooses another page, for example the
edit page:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        global_search:
            admin_route: edit

Hiding Empty Result Boxes
~~~~~~~~~~~~~~~~~~~~~~~~~

By default, the search page shows the boxes of all admins, also those without
results. The option ``global_search.empty_boxes`` changes that: ``fade`` shows
the empty boxes faded out, ``hide`` hides them:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        global_search:
            empty_boxes: hide

The default value is ``show``.
