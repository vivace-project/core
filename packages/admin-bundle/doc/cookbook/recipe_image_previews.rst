Showing Image Previews
======================

This recipe shows the current image of an object in its edit form, below the
file field that replaces it. It builds on :doc:`/cookbook/recipe_file_uploads`:
the entity ``Image`` stores the name of a file in ``public/uploads/images/``
and has a method that returns its public path::

    // src/Entity/Image.php
    public function getWebPath(): ?string
    {
        return null !== $this->filename ? 'uploads/images/'.$this->filename : null;
    }

The Help Text of the Field
--------------------------

The ``help`` option of a Symfony form field shows a text below the field; with
``help_html``, the text may contain HTML. Put an ``<img>`` tag into it when
the object has an image::

    // src/Admin/ImageAdmin.php
    namespace App\Admin;

    use App\Entity\Image;
    use Symfony\Component\Asset\Packages;
    use Symfony\Component\Form\Extension\Core\Type\FileType;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;

    /**
     * @extends AbstractAdmin<Image>
     */
    final class ImageAdmin extends AbstractAdmin
    {
        public function __construct(
            private Packages $packages,
        ) {
            parent::__construct();
        }

        protected function configureFormFields(FormMapper $form): void
        {
            $image = $this->getSubject();

            $fileOptions = ['mapped' => false, 'required' => false];

            if (null !== $image->getWebPath()) {
                $fileOptions['help'] = \sprintf(
                    '<img src="%s" alt="" class="admin-preview">',
                    htmlspecialchars($this->packages->getUrl($image->getWebPath()), \ENT_QUOTES)
                );
                $fileOptions['help_html'] = true;
            }

            $form->add('file', FileType::class, $fileOptions);
        }
    }

The help text is not escaped with ``help_html``, so escape everything you put
into it yourself, as above.

A stylesheet limits the size of the preview; add it with the
``extra_stylesheets`` of the configuration:

.. code-block:: css

    /* public/css/admin.css */
    img.admin-preview {
        max-height: 200px;
        max-width: 200px;
    }

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        assets:
            extra_stylesheets:
                - css/admin.css

Embedded Admins
---------------

The same code works when the admin is embedded in the form of another admin
with ``AdminType``: before the embedded admin builds its fields, the form type
sets its subject to the object of the field, for example the image of a post.
``getSubject()`` then returns that image, or a new one if the post has none.

The Show Page and the List
--------------------------

On the show page and in the list, a field template shows the image. The field
template gets the value of the field as ``value``:

.. code-block:: html+twig

    {# templates/admin/image/show_preview.html.twig #}
    {% extends '@VivaceAdmin/CRUD/base_show_field.html.twig' %}

    {% block field %}
        {% if value %}
            <img src="{{ asset(value) }}" alt="" class="admin-preview">
        {% endif %}
    {% endblock %}

::

    // src/Admin/ImageAdmin.php
    use Vivace\AdminBundle\Show\ShowMapper;

    protected function configureShowFields(ShowMapper $show): void
    {
        $show->add('webPath', null, [
            'label' => 'Image',
            'template' => 'admin/image/show_preview.html.twig',
        ]);
    }

For the list, extend ``@VivaceAdmin/CRUD/base_list_field.html.twig`` the
same way. For images in the mosaic view of the list, see
:doc:`/cookbook/recipe_customizing_a_mosaic_list`.
