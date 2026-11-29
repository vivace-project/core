<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * ---------------------------------------------------------------
 *
 * Originally part of the Sonata Project package.
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */

namespace Vivace\BlockBundle\Tests\Block\Service;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Validation;
use Vivace\BlockBundle\Block\BlockContext;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Block\Service\RssBlockService;
use Vivace\BlockBundle\Form\Mapper\FormMapper;
use Vivace\BlockBundle\Model\Block;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\BlockBundle\Test\BlockServiceTestCase;
use Vivace\Form\Validator\ErrorElement;

#[AllowMockObjectsWithoutExpectations]
final class RssBlockServiceTest extends BlockServiceTestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function provideNonHttpUrls(): iterable
    {
        $fixture = \dirname(__DIR__, 2).'/Fixtures/feed.xml';

        yield 'absolute path' => [$fixture];
        yield 'file wrapper' => ['file://'.$fixture];
        yield 'php filter wrapper' => ['php://filter/read=string.toupper|string.tolower/resource='.$fixture];
        yield 'leading whitespace' => [' file://'.$fixture];
    }

    #[DataProvider('provideNonHttpUrls')]
    public function testExecuteDoesNotReadNonHttpUrls(string $url): void
    {
        $blockContext = static::createStub(BlockContextInterface::class);
        $blockContext->method('getTemplate')->willReturn('@VivaceBlock/Block/block_core_rss.html.twig');
        $blockContext->method('getSettings')->willReturn(['title' => 'foo', 'url' => $url]);
        $blockContext->method('getBlock')->willReturn(static::createStub(BlockInterface::class));

        $this->twig->expects(static::once())->method('render')
            ->with('@VivaceBlock/Block/block_core_rss.html.twig', static::callback(
                static fn (array $parameters): bool => false === $parameters['feeds']
            ))
            ->willReturn('');

        (new RssBlockService($this->twig))->execute($blockContext);
    }

    #[DataProvider('provideNonHttpUrls')]
    public function testValidateRejectsNonHttpUrls(string $url): void
    {
        static::assertGreaterThan(0, $this->countUrlViolations($url));
    }

    public function testValidateAcceptsHttpUrls(): void
    {
        static::assertSame(0, $this->countUrlViolations('https://example.org/feed.rss'));
        static::assertSame(0, $this->countUrlViolations('http://example.org/feed.rss'));
    }

    /**
     * only test if the API is not broken.
     */
    public function testService(): void
    {
        $service = new RssBlockService($this->twig);

        $block = new Block();
        $block->setType('core.text');
        $block->setSettings([
            'content' => 'my text',
        ]);

        $optionResolver = new OptionsResolver();
        $service->configureSettings($optionResolver);

        $blockContext = new BlockContext($block, $optionResolver->resolve());

        $formMapper = $this->createMock(FormMapper::class);
        $formMapper->expects(static::exactly(2))->method('add');

        $service->configureCreateForm($formMapper, $block);
        $service->configureEditForm($formMapper, $block);

        $service->execute($blockContext);
    }

    public function testExecute(): void
    {
        // no real network request in tests, the fake server returns an HTML page instead of a feed
        $httpClient = new MockHttpClient(new MockResponse('<!doctype html><html><body>Not a feed</body></html>'));

        $block = static::createStub(BlockInterface::class);

        $blockContext = static::createStub(BlockContextInterface::class);
        $blockContext->method('getTemplate')
            ->willReturn('@VivaceBlock/Block/block_core_rss.html.twig');
        $blockContext->method('getSettings')
            ->willReturn([
                'title' => 'foo',
                'url' => 'http://example.com',
            ]);
        $blockContext->method('getBlock')
            ->willReturn($block);

        $this->twig->expects(static::once())->method('render')
            ->with('@VivaceBlock/Block/block_core_rss.html.twig', static::callback(
                static fn (array $parameters): bool => false === $parameters['feeds']
                    && $block === $parameters['block']
                    && ['title' => 'foo', 'url' => 'http://example.com'] === $parameters['settings']
            ));

        $service = new RssBlockService($this->twig, httpClient: $httpClient);
        $response = $service->execute($blockContext);

        static::assertInstanceOf(Response::class, $response);
        static::assertSame(1, $httpClient->getRequestsCount());
    }

    private function countUrlViolations(string $url): int
    {
        $block = new Block();
        $block->setSettings(['url' => $url, 'title' => 'foo']);

        $service = new RssBlockService($this->twig);
        $violations = Validation::createValidator()->validate($block, new Callback(
            static function (Block $block, ExecutionContextInterface $context) use ($service): void {
                $service->validate(new ErrorElement($block, $context, null), $block);
            }
        ));

        $count = 0;
        foreach ($violations as $violation) {
            if ('settings[url]' === $violation->getPropertyPath()) {
                ++$count;
            }
        }

        return $count;
    }
}
