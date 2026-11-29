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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\DecoratorTrait;
use Symfony\Component\HttpClient\Exception\TransportException;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\HttpClient\Response\ResponseStream;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\ResponseStreamInterface;
use Twig\Environment;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Block\Service\RssBlockService;
use Vivace\BlockBundle\Model\BlockInterface;

final class RssBlockServiceFetchTest extends TestCase
{
    /**
     * @var array<string, mixed>|null
     */
    private ?array $renderedParameters = null;

    /**
     * @var list<array{string, string, array<string, mixed>}>
     */
    private array $requests = [];

    public function testSmallFeedIsParsed(): void
    {
        $feeds = $this->executeAndGetFeeds(new RssBlockService($this->createTwig(), httpClient: $this->createHttpClient(
            new MockResponse(self::feed('Hello'))
        )));

        static::assertInstanceOf(\SimpleXMLElement::class, $feeds);
        static::assertCount(1, $feeds);
        static::assertCount(1, $this->requests);
        static::assertSame('GET', $this->requests[0][0]);
        static::assertSame('http://feed.test/rss', $this->requests[0][1]);
        static::assertContains('User-Agent: Vivace/RSS Reader', $this->requests[0][2]['headers']);
    }

    public function testFeedLargerThanTheLimitIsIgnored(): void
    {
        // 3 MB in chunks of 64 KB, the default limit is 2 MB
        $feed = self::feed(str_repeat('a', 3 * 1024 * 1024));

        $feeds = $this->executeAndGetFeeds(new RssBlockService($this->createTwig(), httpClient: $this->createHttpClient(
            new MockResponse(str_split($feed, 64 * 1024))
        )));

        static::assertFalse($feeds);
    }

    public function testDownloadStopsAsSoonAsTheLimitIsExceeded(): void
    {
        $httpClient = new class($this->createHttpClient(new MockResponse(array_fill(0, 10, str_repeat('a', 50))))) implements HttpClientInterface {
            use DecoratorTrait;

            public int $streamedChunks = 0;

            public function stream(ResponseInterface|iterable $responses, ?float $timeout = null): ResponseStreamInterface
            {
                return new ResponseStream((function () use ($responses, $timeout): \Generator {
                    foreach ($this->client->stream($responses, $timeout) as $response => $chunk) {
                        ++$this->streamedChunks;

                        yield $response => $chunk;
                    }
                })());
            }
        };

        $feeds = $this->executeAndGetFeeds(new RssBlockService($this->createTwig(), maxFeedSize: 100, httpClient: $httpClient));

        static::assertFalse($feeds);
        // the first chunk with the headers and the three chunks of 50 bytes up to the one that exceeds 100 bytes
        static::assertSame(4, $httpClient->streamedChunks);
    }

    public function testFeedAtTheLimitIsParsed(): void
    {
        $feed = self::feed('Hello');

        $feeds = $this->executeAndGetFeeds(new RssBlockService($this->createTwig(), maxFeedSize: \strlen($feed), httpClient: $this->createHttpClient(
            new MockResponse(str_split($feed, 10))
        )));

        static::assertInstanceOf(\SimpleXMLElement::class, $feeds);
        static::assertCount(1, $feeds);
    }

    public function testSlowFeedIsAbortedAfterTheMaximumDuration(): void
    {
        // the client enforces "max_duration" for the whole request and reports it as a transport error
        $feeds = $this->executeAndGetFeeds(new RssBlockService($this->createTwig(), maxFetchDuration: 0.5, httpClient: $this->createHttpClient(
            new MockResponse(['<?xml version="1.0"?><rss version="2.0">', new TransportException('Max duration was reached for "http://feed.test/rss".')])
        )));

        static::assertFalse($feeds);
        static::assertCount(1, $this->requests);
        static::assertSame(0.5, $this->requests[0][2]['max_duration']);
        static::assertSame(2.0, $this->requests[0][2]['timeout']);
    }

    public function testRedirectsAreLimited(): void
    {
        // when the limit is reached, the client returns the last redirect response
        $feeds = $this->executeAndGetFeeds(new RssBlockService($this->createTwig(), httpClient: $this->createHttpClient(
            new MockResponse(self::feed('Hello'), ['http_code' => 302, 'response_headers' => ['Location' => 'http://feed.test/next']])
        )));

        static::assertFalse($feeds);
        static::assertCount(1, $this->requests);
        static::assertSame(5, $this->requests[0][2]['max_redirects']);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideUrlWithForbiddenSchemeIsNeverRequestedCases(): iterable
    {
        // %s is replaced with the path of a local feed file, so reading it would show up as a parsed feed
        yield 'absolute path' => ['%s'];
        yield 'file wrapper' => ['file://%s'];
        yield 'php filter wrapper' => ['php://filter/resource=%s'];
        yield 'ftp' => ['ftp://feed.test/rss'];
    }

    #[DataProvider('provideUrlWithForbiddenSchemeIsNeverRequestedCases')]
    public function testUrlWithForbiddenSchemeIsNeverRequested(string $url): void
    {
        $file = tempnam(sys_get_temp_dir(), 'vivace_block_rss');
        static::assertIsString($file);
        file_put_contents($file, self::feed('Local'));

        $httpClient = $this->createHttpClient(new MockResponse(self::feed('Hello')));

        try {
            $feeds = $this->executeAndGetFeeds(new RssBlockService($this->createTwig(), httpClient: $httpClient), \sprintf($url, $file));
        } finally {
            unlink($file);
        }

        static::assertFalse($feeds);
        static::assertSame([], $this->requests);
        static::assertSame(0, $httpClient->getRequestsCount());
    }

    /**
     * @return iterable<string, array{MockResponse}>
     */
    public static function provideFailedRequestShowsNoFeedCases(): iterable
    {
        yield 'not found' => [new MockResponse(self::feed('Hello'), ['http_code' => 404])];
        yield 'server error' => [new MockResponse(self::feed('Hello'), ['http_code' => 500])];
        yield 'unknown host' => [new MockResponse('', ['error' => 'Could not resolve host "feed.test".'])];
        yield 'connection lost' => [new MockResponse(['<?xml version="1.0"?>', new TransportException('Connection reset by peer.')])];
        yield 'idle timeout' => [new MockResponse(['<?xml version="1.0"?>', ''])];
    }

    #[DataProvider('provideFailedRequestShowsNoFeedCases')]
    public function testFailedRequestShowsNoFeed(MockResponse $response): void
    {
        $feeds = $this->executeAndGetFeeds(new RssBlockService($this->createTwig(), httpClient: $this->createHttpClient($response)));

        static::assertFalse($feeds);
        static::assertCount(1, $this->requests);
    }

    private static function feed(string $description): string
    {
        return '<?xml version="1.0"?><rss version="2.0"><channel><title>t</title><item><title>i</title>'
            .'<link>https://example.org/</link><description>'.$description.'</description></item></channel></rss>';
    }

    private function createHttpClient(MockResponse $response): MockHttpClient
    {
        // no base URI, like the client the block creates when none is injected
        return new MockHttpClient(function (string $method, string $url, array $options) use ($response): MockResponse {
            $this->requests[] = [$method, $url, $options];

            return $response;
        }, null);
    }

    private function createTwig(): Environment
    {
        $twig = $this->createMock(Environment::class);
        $twig->expects(static::once())->method('render')
            ->willReturnCallback(function (string $view, array $parameters): string {
                $this->renderedParameters = $parameters;

                return '';
            });

        return $twig;
    }

    private function executeAndGetFeeds(RssBlockService $service, string $url = 'http://feed.test/rss'): mixed
    {
        $blockContext = static::createStub(BlockContextInterface::class);
        $blockContext->method('getTemplate')->willReturn('@VivaceBlock/Block/block_core_rss.html.twig');
        $blockContext->method('getSettings')->willReturn(['title' => 'foo', 'url' => $url]);
        $blockContext->method('getBlock')->willReturn(static::createStub(BlockInterface::class));

        $service->execute($blockContext);

        static::assertIsArray($this->renderedParameters);

        return $this->renderedParameters['feeds'];
    }
}
