iCheck
======

The admin's own layout styles checkboxes and radio buttons with the jQuery
plugin `iCheck`_. It applies to every checkbox and radio button of the
admin's pages, except those inside a ``label.btn``.

Turning iCheck Off
------------------

To use the browser's checkboxes and radio buttons, turn iCheck off in the
configuration:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            use_icheck: false

Turning It Off for Some Fields
------------------------------

To leave a single checkbox or radio button alone, give it the attribute
``data-vivace-icheck`` with the string ``"false"``::

    // src/Admin/PostAdmin.php
    use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
    use Vivace\AdminBundle\Form\FormMapper;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('published', CheckboxType::class, [
                'required' => false,
                'attr' => ['data-vivace-icheck' => 'false'],
            ]);
    }

For fields that render a group of checkboxes or radio buttons, such as a
``ChoiceType`` or ``ChoiceFieldMaskType`` with ``expanded: true``, set the
attribute on every choice with ``choice_attr``, and on the empty choice with
``placeholder_attr``::

    // src/Admin/PostAdmin.php
    use Vivace\AdminBundle\Form\Type\ChoiceFieldMaskType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('linkType', ChoiceFieldMaskType::class, [
                'choices' => ['Page' => 'page', 'URL' => 'url'],
                'map' => ['page' => ['page'], 'url' => ['url']],
                'expanded' => true,
                'choice_attr' => static fn (): array => ['data-vivace-icheck' => 'false'],
                'placeholder_attr' => ['data-vivace-icheck' => 'false'],
            ]);
    }

.. note::

    ``vivace-project/adminlte-theme-bundle`` does not use iCheck: it shows
    Bootstrap 5's checkboxes and radio buttons, and ``use_icheck`` has no
    effect there.

.. _`iCheck`: https://github.com/fronteed/icheck
