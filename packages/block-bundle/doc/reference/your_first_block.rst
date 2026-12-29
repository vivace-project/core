Your First Block
================

This page builds a block that lists the latest posts of a blog. A block
consists of a block service, which defines the settings of the block and
prepares the data, and a Twig template, which renders it.

There is one instance of a block service, but it renders any number of blocks:
each call of ``vivace_block_render()`` and each block stored in your database
is a block of its own, with its own settings.

The Block Service
-----------------

A block service implements
``Vivace\BlockBundle\Block\Service\BlockServiceInterface``. Extending
``Vivace\BlockBundle\Block\Service\AbstractBlockService`` gives you most of
it; you write two methods:

* ``configureSettings()`` defines the settings of the block and their defaults
  with Symfony's ``OptionsResolver``;
* ``execute()`` prepares the data and renders the template.

::

    // src/Block/LatestPostsBlockService.php
    namespace App\Block;

    use App\Repository\PostRepository;
    use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\OptionsResolver\OptionsResolver;
    use Twig\Environment;
    use Vivace\BlockBundle\Block\BlockContextInterface;
    use Vivace\BlockBundle\Block\Service\AbstractBlockService;

    #[AutoconfigureTag('vivace.block')]
    final class LatestPostsBlockService extends AbstractBlockService
    {
        public function __construct(
            Environment $twig,
            private PostRepository $posts,
        ) {
            parent::__construct($twig);
        }

        public function configureSettings(OptionsResolver $resolver): void
        {
            $resolver->setDefaults([
                'title' => 'Latest posts',
                'limit' => 5,
                'template' => 'block/latest_posts.html.twig',
            ]);
            $resolver->setAllowedTypes('limit', 'int');
        }

        public function execute(BlockContextInterface $blockContext, ?Response $response = null): Response
        {
            $settings = $blockContext->getSettings();

            return $this->renderResponse($blockContext->getTemplate(), [
                'block' => $blockContext->getBlock(),
                'settings' => $settings,
                'posts' => $this->posts->findBy([], ['createdAt' => 'DESC'], $settings['limit']),
            ], $response);
        }
    }

The settings of the example are:

* ``title``: the title above the list;
* ``limit``: the number of posts;
* ``template``: the template that renders the block. Every block has this
  setting; ``$blockContext->getTemplate()`` returns it.

The block context holds the block and its resolved settings: the defaults of
``configureSettings()``, overridden by the default settings of the
:doc:`configuration </reference/configuration>`, by the settings of the block
and by the settings passed in Twig.

The Template
------------

The template extends the base template of all blocks,
``vivace_block.templates.block_base``, and fills its block ``block``:

.. code-block:: html+twig

    {# templates/block/latest_posts.html.twig #}
    {% extends vivace_block.templates.block_base %}

    {% block block %}
        <h3>{{ settings.title }}</h3>
        <ul>
            {% for post in posts %}
                <li>{{ post.title }}</li>
            {% else %}
                <li>No posts yet.</li>
            {% endfor %}
        </ul>
    {% endblock %}

The Service
-----------

The attribute ``AutoconfigureTag`` gives the service the tag ``vivace.block``,
which makes it a block service. With the default ``config/services.yaml`` of
Symfony, which registers the classes of ``src/`` with autoconfiguration, there
is nothing else to do. The type of the block is then its class name.

To give the block a shorter type, leave out the attribute and register the
service with an id of your choice:

.. code-block:: yaml

    # config/services.yaml
    services:
        app.block.latest_posts:
            class: App\Block\LatestPostsBlockService
            tags: [vivace.block]

Rendering the Block
-------------------

Render the block in any template:

.. code-block:: html+twig

    {# templates/blog/index.html.twig #}
    {{ vivace_block_render({ type: 'App\\Block\\LatestPostsBlockService' }, {
        title: 'Recent articles',
        limit: 3,
    }) }}

Or put it on the dashboard of the Vivace admin:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        dashboard:
            blocks:
                - type: App\Block\LatestPostsBlockService
                  position: right
                  settings:
                      limit: 10

``debug:vivace:block`` now lists the block with its defaults.

Editable Blocks
---------------

Applications that let their users create and edit blocks, for example with an
admin of block entities, need a form for the settings of each block. A block
service provides it by implementing
``Vivace\BlockBundle\Block\Service\EditableBlockService`` as well:

* ``configureCreateForm()`` and ``configureEditForm()`` add the fields of the
  settings to a ``Vivace\BlockBundle\Form\Mapper\FormMapper``. The form mapper
  of the Vivace admin implements this interface;
* ``validate()`` checks the settings with an ``ErrorElement`` of
  `Vivace Form Extensions`_;
* ``getMetadata()`` returns a title and an icon for lists of block types.

::

    // src/Block/LatestPostsBlockService.php
    namespace App\Block;

    use Symfony\Component\Form\Extension\Core\Type\IntegerType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Symfony\Component\Validator\Constraints\NotBlank;
    use Symfony\Component\Validator\Constraints\Range;
    use Vivace\BlockBundle\Block\Service\AbstractBlockService;
    use Vivace\BlockBundle\Block\Service\EditableBlockService;
    use Vivace\BlockBundle\Form\Mapper\FormMapper;
    use Vivace\BlockBundle\Meta\Metadata;
    use Vivace\BlockBundle\Meta\MetadataInterface;
    use Vivace\BlockBundle\Model\BlockInterface;
    use Vivace\Form\Type\ImmutableArrayType;
    use Vivace\Form\Validator\ErrorElement;

    final class LatestPostsBlockService extends AbstractBlockService implements EditableBlockService
    {
        // ...

        public function configureCreateForm(FormMapper $form, BlockInterface $block): void
        {
            $this->configureEditForm($form, $block);
        }

        public function configureEditForm(FormMapper $form, BlockInterface $block): void
        {
            $form->add('settings', ImmutableArrayType::class, [
                'keys' => [
                    ['title', TextType::class, ['required' => false]],
                    ['limit', IntegerType::class, []],
                ],
            ]);
        }

        public function validate(ErrorElement $errorElement, BlockInterface $block): void
        {
            $errorElement
                ->with('settings[title]')
                    ->addConstraint(new NotBlank())
                ->end()
                ->with('settings[limit]')
                    ->addConstraint(new Range(min: 1, max: 20))
                ->end();
        }

        public function getMetadata(): MetadataInterface
        {
            return new Metadata('Latest posts', null, null, 'messages', ['class' => 'fa fa-list']);
        }
    }

``ImmutableArrayType`` edits the settings array of the block with a field for
each key. To validate a block, call ``validate()`` of the block service manager
(the service ``vivace.block.manager``) with an ``ErrorElement`` for the block,
for example from a constraint validator of your block entity. It calls
``validate()`` of the block service, if the service is editable.

.. _`Vivace Form Extensions`: https://github.com/vivace-project/form-extensions
