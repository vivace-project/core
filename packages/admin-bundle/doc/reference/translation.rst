Translation
===========

The admin translates two kinds of texts with different translation domains:

* its own texts, such as buttons, flash messages and the labels of its
  standard actions, in the ``VivaceAdminBundle`` domain; the bundle ships
  translations for many languages;
* the texts of your admins, such as the labels of fields, groups and menu
  items, in the translation domain of each admin.

Translation Domains
-------------------

Set the default translation domain of your admins in the configuration. Most
applications use ``messages``:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        options:
            default_translation_domain: messages

.. caution::

    Always set this option. Without it, the bundle triggers a deprecation
    notice, translates the labels of the admins in the ``messages`` domain and
    the labels of the menu groups in the ``VivaceAdminBundle`` domain.

An admin can use another domain, for example an admin of a bundle that ships
its own translations. Set it with the ``translation_domain`` attribute of the
service tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.project:
            class: App\Admin\ProjectAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Project, manager_type: orm, group: projects, label: Project, translation_domain: projects }

The ``label`` of the tag, the name of the admin in the menu and on the
dashboard, is translated in this domain too. The menu groups of the
configuration have their own ``translation_domain`` option (see
:doc:`dashboard`).

In templates, ``admin.translationDomain`` returns the domain of the current
admin. Use it instead of a fixed domain, so the template works for admins with
other domains as well:

.. code-block:: html+twig

    {# templates/admin/post/list.html.twig #}
    {{ 'message_publish_all'|trans({}, admin.translationDomain) }}

    {# the texts of the bundle #}
    {{ 'btn_preview'|trans({}, 'VivaceAdminBundle') }}

Field Labels
------------

The Label of a Field
~~~~~~~~~~~~~~~~~~~~

Without a label, a field gets one generated from its name by the label
strategy of the admin (see below). To set it yourself, pass the ``label``
option: in the form options for form fields, in the field description options
for list, filter and show fields::

    // src/Admin/PageAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;

    final class PageAdmin extends AbstractAdmin
    {
        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('isValid', null, [
                    'required' => false,
                    'label' => 'label.is_valid',
                ]);
        }

        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->addIdentifier('title', null, ['label' => 'label.title']);
        }
    }

The label is a translation key in the domain of the admin. In forms,
``'label' => false`` hides the label.

Overriding the Translation Domain
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

A form group or a single field can use another translation domain than its
admin. This is useful in :doc:`extensions`: the extension and its
translations live in one place, but the fields appear in many admins.

The domain of a group applies to all its fields; a field can override it. For
form fields, pass it in the field description options, the fourth argument of
``add()``::

    // src/Admin/Extension/PublishableExtension.php
    use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
    use Symfony\Component\Form\Extension\Core\Type\DateType;
    use Vivace\AdminBundle\Form\FormMapper;

    public function configureFormFields(FormMapper $form): void
    {
        $form
            ->with('publishing', ['translation_domain' => 'publishing'])
                ->add('publishable', CheckboxType::class, ['required' => false], [
                    'translation_domain' => 'messages',
                ])
                ->add('publishedAt', DateType::class)
            ->end();
    }

``'translation_domain' => false`` turns off the translation of a field: its
label is shown as it is.

Label Strategies
----------------

A label strategy turns the name of a field into a label or a translation key.
It is a quick way to get readable labels without setting ``label`` on every
field. The bundle comes with these strategies:

=================================================== =============================== =======================
Service                                             Result                          ``isValid`` becomes
=================================================== =============================== =======================
``vivace.admin.label.strategy.native`` (default)    words with capitals             ``Is Valid``
``vivace.admin.label.strategy.form_component``      like Symfony's form component   ``Isvalid``
``vivace.admin.label.strategy.underscore``          a translation key               ``form.label_is_valid``
``vivace.admin.label.strategy.noop``                the name unchanged              ``isValid``
=================================================== =============================== =======================

``native`` suits applications in one language, where the labels are the texts
to show. ``underscore`` suits translated applications: the keys contain the
context (``form``, ``list``, ``filter``, ``show``, ``breadcrumb``, ``export``,
``batch``) and the type (``label``, ``link``, ``group``), so you can translate
the label of a field differently in the form and in the list. It is
reasonable to start with ``native`` and switch to ``underscore`` when the
application gets translated.

Set the strategy of all admins in the configuration:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        default_admin_services:
            label_translator_strategy: vivace.admin.label.strategy.underscore

or of one admin with the ``label_translator_strategy`` attribute of its tag:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.project:
            class: App\Admin\ProjectAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Project, manager_type: orm, label: Project, label_translator_strategy: vivace.admin.label.strategy.underscore }

A strategy of your own implements
``Vivace\AdminBundle\Translator\LabelTranslatorStrategyInterface``. Its
``getLabel()`` method receives the field name, the context and the type. This
one writes labels in sentence case, ``shippingMethod`` becomes "Shipping
method"::

    // src/Admin/SentenceCaseLabelStrategy.php
    namespace App\Admin;

    use Vivace\AdminBundle\Translator\LabelTranslatorStrategyInterface;

    final class SentenceCaseLabelStrategy implements LabelTranslatorStrategyInterface
    {
        public function getLabel(string $label, string $context = '', string $type = ''): string
        {
            $words = preg_replace('~(?<=\w)([A-Z])~', ' $1', str_replace(['_', '.'], ' ', $label)) ?? $label;

            return ucfirst(strtolower(trim(preg_replace('~\s+~', ' ', $words) ?? $words)));
        }
    }

Register the class as a service (with the default ``services.yaml`` it is
one already) and use its service id, here the class name, in
``label_translator_strategy``.

.. note::

    The label is always passed to the translator, whatever the strategy. The
    strategy only decides what the translation key looks like.

Extracting the Labels
---------------------

Symfony's ``translation:extract`` command also collects the labels the admins
generate with their label strategies, together with the labels of the admins
and of the menu groups:

.. code-block:: terminal

    $ php bin/console translation:extract --force de

Labels you set with the ``label`` option are not collected; add them to your
translation files yourself.
