Row Templates
=============

A list shows one table row per object, with one cell per field. For some
models, a different layout reads better: a comment, for example, with its
author and date in one line and the text below. A row template of your own
renders the cells of a row as you like, while the list keeps its columns
for the batch checkbox and the actions.

The Template
------------

The ``inner_list_row`` template renders the cells of one row. The default,
``@VivaceAdmin/CRUD/list_inner_row.html.twig``, renders one cell per field.
This template renders the batch checkbox and the actions as usual, and one
wide cell for the content in between; its ``colspan`` covers the columns of
the other fields:

.. code-block:: html+twig

    {# templates/admin/comment/list_inner_row.html.twig #}
    {% set batch = constant('Vivace\\AdminBundle\\Datagrid\\ListMapper::NAME_BATCH') %}
    {% set select = constant('Vivace\\AdminBundle\\Datagrid\\ListMapper::NAME_SELECT') %}
    {% set actions = constant('Vivace\\AdminBundle\\Datagrid\\ListMapper::NAME_ACTIONS') %}
    {% set is_ajax = app.request.isXmlHttpRequest %}
    {% set fields = admin.list.getElements()|filter(field => field.name not in [batch, select, actions]
        and not (is_ajax and field.option('ajax_hidden'))) %}

    {% if admin.list.has(batch) %}
        {{ object|render_list_element(admin.list[batch]) }}
    {% endif %}

    <td class="vivace-ba-list-field" colspan="{{ fields|length }}">
        <strong>{{ object.author }}</strong>, {{ object.createdAt|date('d.m.Y H:i') }}
        <p>{{ object.message }}</p>
    </td>

    {% if admin.list.has(actions) and not is_ajax %}
        {{ object|render_list_element(admin.list[actions]) }}
    {% endif %}

    {% if admin.list.has(select) %}
        {{ object|render_list_element(admin.list[select]) }}
    {% endif %}

``render_list_element`` renders a field of the list with its template,
including its ``<td>`` element. ``admin.list`` holds the fields of the list,
so ``object|render_list_element(admin.list['author'])`` renders the author
field as the table would.

The special columns depend on the request. The batch checkbox exists only if
the admin has batch actions, and not in AJAX requests, for example when the
list is opened in a modal to choose an object. In AJAX requests, the actions
are left out and a column with a button to choose the object is added at the
end. The template above follows the header of the table in all these cases.

The fields you add in ``configureListFields()`` still define the column
headers, the sorting and the filters of the list::

    // src/Admin/CommentAdmin.php
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('author')
            ->add('createdAt')
            ->add('message')
            ->add(ListMapper::NAME_ACTIONS, null, [
                'actions' => ['edit' => [], 'delete' => []],
            ]);
    }

Using the Template
------------------

Set the template for the admin::

    // src/Admin/CommentAdmin.php
    protected function configure(): void
    {
        $this->setTemplate('inner_list_row', 'admin/comment/list_inner_row.html.twig');
    }

A row template can break features of the list, such as inline editing or the
links of the identifier field, if it leaves them out. Render the fields with
``render_list_element`` where you can, and look at the default templates
before you replace them.
