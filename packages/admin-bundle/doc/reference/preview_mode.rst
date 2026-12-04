Preview Mode
============

The preview mode shows an object before it is saved: on the create and the
edit page, a "Preview" button renders the object with the values of the
form, without saving it. The user then approves the preview, which saves the
object as if there had been no preview, or declines it and returns to the
form with all changes still in it.

Enable it for an admin with the ``$supportsPreviewMode`` property::

    // src/Admin/ProductAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;

    final class ProductAdmin extends AbstractAdmin
    {
        protected $supportsPreviewMode = true;
    }

The form must be valid for the preview: with errors, the form is shown again
instead.

Showing the Object as Your Front End Does
-----------------------------------------

By default, the preview shows the fields of the show page of the admin (see
:doc:`action_show`). It becomes more useful when it shows the object as the
visitors of your site will see it. The preview page is rendered by the
``preview`` template, ``@VivaceAdmin/CRUD/preview.html.twig``. It extends the
edit page: the block ``preview`` renders the object above the form, and the
buttons below the form are "Approve" and "Decline". The form stays on the
page, so its values are submitted again with either button.

To show something else, extend this template and override the ``preview``
block. The object with the submitted values is in the ``object`` variable:

.. code-block:: html+twig

    {# templates/admin/product/preview.html.twig #}
    {% extends '@VivaceAdmin/CRUD/preview.html.twig' %}

    {% block preview %}
        <div class="product-card">
            <h3>{{ object.name }}</h3>
            <p>{{ object.description }}</p>
            <p class="price">{{ object.price }}</p>
        </div>
    {% endblock %}

Then set the template for the admin, in its ``configure()`` method::

    // src/Admin/ProductAdmin.php
    protected function configure(): void
    {
        $this->setTemplate('preview', 'admin/product/preview.html.twig');
    }

or for all admins in the configuration:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            preview: admin/preview.html.twig

If your front end has a Twig template for the object, include it in the
``preview`` block. Add the stylesheets it needs with the ``stylesheets`` block
of the template or with ``vivace_admin.assets.extra_stylesheets``.

The form is still visible below the preview. To show only the buttons, hide
its fields with a stylesheet of your own; the template wraps the form in an
element with the class ``vivace-preview-form-container``:

.. code-block:: css

    /* public/css/admin.css, added with vivace_admin.assets.extra_stylesheets */
    .vivace-preview-form-container form > .row {
        display: none;
    }

The fields are hidden, not removed, so their values are still submitted.

To change the buttons as well, override the block ``formactions``. They must
submit the form with the names ``btn_preview_approve`` and
``btn_preview_decline``:

.. code-block:: html+twig

    {# templates/admin/product/preview.html.twig #}
    {% block formactions %}
        <button class="btn btn-success" type="submit" name="btn_preview_approve">
            {{ 'btn_preview_approve'|trans({}, 'VivaceAdminBundle') }}
        </button>
        <button class="btn btn-danger" type="submit" name="btn_preview_decline">
            {{ 'btn_preview_decline'|trans({}, 'VivaceAdminBundle') }}
        </button>
    {% endblock %}

.. note::

    The optional ``vivace-project/adminlte-theme-bundle`` has its own preview
    template with the same blocks; extend
    ``@VivaceAdmin/CRUD/preview.html.twig`` as above to get the theme's version
    when the theme is installed.
