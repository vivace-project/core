Testing
=======

``Vivace\BlockBundle\Test\BlockServiceTestCase`` is a base class for PHPUnit
tests of block services. It prepares a mocked Twig environment
(``$this->twig``) and a block context manager, and has two helpers:

* ``getBlockContext()`` resolves the settings of a block service, as the bundle
  does for a block without settings of its own and without default settings in
  the configuration, and returns the block context;
* ``assertSettings()`` compares the settings of a block context with the
  expected ones. It adds the setting ``attr``, which every block has.

These tests check the defaults and the rendering of the block service of
:doc:`Your First Block </reference/your_first_block>`::

    // tests/Block/LatestPostsBlockServiceTest.php
    namespace App\Tests\Block;

    use App\Block\LatestPostsBlockService;
    use App\Repository\PostRepository;
    use Vivace\BlockBundle\Test\BlockServiceTestCase;

    final class LatestPostsBlockServiceTest extends BlockServiceTestCase
    {
        public function testDefaultSettings(): void
        {
            $blockService = new LatestPostsBlockService($this->twig, $this->createStub(PostRepository::class));
            $blockContext = $this->getBlockContext($blockService);

            $this->assertSettings([
                'title' => 'Latest posts',
                'limit' => 5,
                'template' => 'block/latest_posts.html.twig',
            ], $blockContext);
        }

        public function testExecute(): void
        {
            $posts = $this->createStub(PostRepository::class);
            $posts->method('findBy')->willReturn([]);

            $this->twig->expects($this->once())
                ->method('render')
                ->with('block/latest_posts.html.twig', $this->callback(
                    static fn (array $parameters): bool => [] === $parameters['posts'] && 5 === $parameters['settings']['limit'],
                ))
                ->willReturn('<ul></ul>');

            $blockService = new LatestPostsBlockService($this->twig, $posts);
            $response = $blockService->execute($this->getBlockContext($blockService));

            $this->assertSame('<ul></ul>', $response->getContent());
        }
    }

``getBlockContext()`` uses a mocked block whose settings are empty, so the
context holds the defaults of the block service. To test the template itself,
render the block in a functional test with ``vivace_block_render()``.
