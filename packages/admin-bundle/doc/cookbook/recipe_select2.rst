Select2
=======

The admin's own layout turns select boxes into `Select2`_ widgets: a select
box with a search field, which suits long lists of choices. It applies to
every ``select`` element of the admin's pages.

Turning Select2 Off
-------------------

To use the browser's select boxes, turn Select2 off in the configuration:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            use_select2: false

The autocomplete fields (``ModelAutocompleteType``) and sortable choice
fields always use Select2, because they are built on it.

Turning It Off for Some Fields
------------------------------

To keep a single select box as it is, give it the attribute
``data-vivace-select2`` with the string ``"false"``::

    // src/Admin/PostAdmin.php
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\ModelType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('category', ModelType::class, [
                'attr' => ['data-vivace-select2' => 'false'],
            ]);
    }

Options
-------

More attributes set options of Select2. Their values are strings as well.

``data-vivace-select2-allow-clear``
    Whether the widget has a button that clears the selection: ``"true"`` or
    ``"false"``. By default, a select box has it if it has an empty choice or
    a ``data-placeholder``.

``data-vivace-select2-allow-tags``
    ``"true"`` lets the user enter values that are not among the choices.

``data-vivace-select2-minimumResultsForSearch``
    The number of choices from which the widget shows its search field.
    Default: ``"10"``.

``data-vivace-select2-maximumSelectionLength``
    The maximum number of choices the user can select in a multiple select
    box.

::

    // src/Admin/PostAdmin.php
    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('tags', ModelType::class, [
                'multiple' => true,
                'attr' => [
                    'data-vivace-select2-allow-clear' => 'false',
                    'data-vivace-select2-minimumResultsForSearch' => '5',
                    'data-vivace-select2-maximumSelectionLength' => '3',
                ],
            ]);
    }

.. note::

    ``vivace-project/adminlte-theme-bundle`` replaces Select2 with Tom Select.
    Its option ``select.enabled`` follows ``use_select2`` by default. Tom
    Select reads ``data-vivace-select2``, ``data-vivace-select2-allow-clear``,
    ``data-vivace-select2-allow-tags`` and ``data-placeholder``, but the two
    numeric options under other names: ``data-vivace-select2-minimum-results-for-search``
    and ``data-vivace-select2-maximum-selection-length``. To support both,
    set both names.

.. _`Select2`: https://select2.org/
