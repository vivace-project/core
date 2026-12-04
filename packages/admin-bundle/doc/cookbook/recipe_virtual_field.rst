Virtual Fields
==============

Some fields of a list or a show page have no property in the model: the
column of the batch checkboxes (``ListMapper::NAME_BATCH``), the column of
the actions (``ListMapper::NAME_ACTIONS``) and the column of the selection
buttons in a modal (``ListMapper::NAME_SELECT``). The admin marks them with
the field description option ``virtual_field``. For a virtual field, the
admin does not read a value from the object; the value is ``null``, and the
template of the field renders whatever it needs.

Your own fields can be virtual as well, for example a column that combines
several properties in its template::

    // src/Admin/OrderAdmin.php
    use Vivace\AdminBundle\Datagrid\ListMapper;

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('number')
            ->add('summary', null, [
                'virtual_field' => true,
                'template' => 'admin/order/list_summary.html.twig',
            ]);
    }

.. code-block:: html+twig

    {# templates/admin/order/list_summary.html.twig #}
    {% extends '@VivaceAdmin/CRUD/base_list_field.html.twig' %}

    {% block field %}
        {{ object.items|length }} items for {{ object.customer }}
    {% endblock %}

Without ``virtual_field``, the admin would try to read the property
``summary`` of the order and fail, because there is none.
