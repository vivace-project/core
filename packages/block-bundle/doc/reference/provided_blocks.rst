Provided Blocks
===============

The bundle provides a few block services. Use them as they are, or read their
code for ideas for :doc:`your own blocks </reference/your_first_block>`. The
console lists them with their default settings:

.. code-block:: terminal

    $ php bin/console debug:vivace:block

Every block also has the settings ``template`` (the Twig template that renders
it) and ``attr`` (an array, empty by default, for your templates).

Text Block
----------

Type ``vivace.block.service.text``. It outputs the setting ``content`` as it
is, HTML included:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'vivace.block.service.text' }, {
        content: '<p class="notice">Our office is closed on Monday.</p>',
    }) }}

Settings: ``content`` (default: ``Insert your custom content here``) and
``template`` (default: ``@VivaceBlock/Block/block_core_text.html.twig``).

.. caution::

    The content is not escaped. Don't pass text that users entered without
    escaping or sanitizing it first.

Template Block
--------------

Type ``vivace.block.service.template``. It renders the Twig template of the
setting ``template`` and passes it the variables ``block`` and ``settings``:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'vivace.block.service.template' }, {
        template: 'block/opening_hours.html.twig',
    }) }}

Without a template, it renders ``@VivaceBlock/Block/block_template.html.twig``,
a short help text. The template block is handy while a page is still static,
see :doc:`Rapid Prototyping </cookbook/rapid_prototyping>`.

RSS Block
---------

Type ``vivace.block.service.rss``. It reads an RSS feed and lists its items
with their title, link and description:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'vivace.block.service.rss' }, {
        title: 'News',
        url: 'https://example.com/news.rss',
    }) }}

Settings:

* ``url`` (default: ``false``): the URL of the feed;
* ``title`` (default: ``null``): the title above the items, translated in
  ``translation_domain`` if you set one;
* ``translation_domain`` (default: ``null``);
* ``icon`` (default: ``fa fa-rss-square``): the CSS classes of the icon next to
  the title;
* ``class`` (default: ``null``): CSS classes for the box;
* ``template`` (default: ``@VivaceBlock/Block/block_core_rss.html.twig``).

The block downloads the feed each time it is rendered, while the page waits,
and gives up after two seconds without an answer. If the download fails, the
block shows "No feeds available.". On pages with many visitors, write a block
of your own that caches the feed.

The template of the bundle uses the markup of Bootstrap 3 (a panel). With
`VivaceAdminlteThemeBundle`_, the block is an AdminLTE 4 card instead.

Menu Block
----------

Type ``vivace.block.service.menu``. It renders a menu of `KnpMenuBundle`_ and
exists only when KnpMenuBundle is installed:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    {{ vivace_block_render({ type: 'vivace.block.service.menu' }, {
        menu_name: 'main',
        current_class: 'active',
    }) }}

Settings:

* ``menu_name`` (default: ``''``): the name of the menu, as ``knp_menu_render()``
  takes it;
* ``current_class`` (default: ``active``), ``first_class`` and ``last_class``
  (default: ``false``): the CSS classes of the current, the first and the last
  item;
* ``safe_labels`` (default: ``false``): renders the labels of items marked as
  safe without escaping them;
* ``menu_template`` (default: ``null``): the KnpMenu template. The bundle has
  ``@VivaceBlock/Block/block_side_menu_template.html.twig`` for a side menu of
  ``<div>`` elements;
* ``title`` (default: ``''``): a title, which the default template does not
  show;
* ``template`` (default: ``@VivaceBlock/Block/block_core_menu.html.twig``).

The edit form of the menu block offers the menus registered as services with
the tag ``knp_menu.menu`` and an ``alias``.

To show menus of your own in a different way, extend
``Vivace\BlockBundle\Block\Service\AbstractMenuBlockService`` and implement
``getMenu()``, which returns the menu (an ``ItemInterface``) or its name.

Container Block
---------------

Type ``vivace.block.service.container``. It renders the children of a block
object, one after the other, for applications that store trees of blocks. Its
settings:

* ``layout`` (default: ``{{ CONTENT }}``): HTML around the children; the
  children replace ``{{ CONTENT }}``;
* ``class`` (default: ``''``): CSS classes for the container;
* ``code`` (default: ``''``): a name for the container;
* ``template`` (default: ``@VivaceBlock/Block/block_container.html.twig``).

Rendered from an array in Twig, a container has no children and only outputs
its layout.

Empty Block
-----------

Type ``vivace.block.service.empty``. It renders nothing. A
:ref:`block loader <block-loaders>` can return a block of this type when it
finds no block, so that a page shows nothing instead of an error.

Blocks of Other Vivace Packages
-------------------------------

VivaceAdminBundle provides the blocks of the admin dashboard
(``vivace.admin.block.admin_list``, ``vivace.admin.block.stats``,
``vivace.admin.block.admin_preview`` and
``vivace.admin.block.search_result``), and VivaceAdminORMBundle a block with
the latest revisions of EntityAudit (``vivace.admin_orm.block.audit``). Their
documentation describes them. See `Vivace Core`_.

.. _`VivaceAdminlteThemeBundle`: https://github.com/vivace-project/adminlte-theme-bundle
.. _`KnpMenuBundle`: https://github.com/KnpLabs/KnpMenuBundle
.. _`Vivace Core`: https://github.com/vivace-project/core
