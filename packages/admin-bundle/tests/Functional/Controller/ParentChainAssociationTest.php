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

namespace Vivace\AdminBundle\Tests\Functional\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * The test app nests foo > bar > baz. The bar "orphan" belongs to no foo, so it must not be reachable
 * under a foo, also not through the actions of its own children.
 */
final class ParentChainAssociationTest extends WebTestCase
{
    protected function tearDown(): void
    {
        restore_exception_handler();

        parent::tearDown();
    }

    #[DataProvider('provideValidChainCases')]
    public function testValidChain(string $url): void
    {
        $client = static::createClient();
        $client->request(Request::METHOD_GET, $url);

        static::assertSame(Response::HTTP_OK, $client->getResponse()->getStatusCode());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideValidChainCases(): iterable
    {
        yield 'show' => ['/admin/tests/app/foo/test_id/bar/test_id/baz/test_id/show'];
        yield 'list' => ['/admin/tests/app/foo/test_id/bar/test_id/baz/list'];
        yield 'create' => ['/admin/tests/app/foo/test_id/bar/test_id/baz/create'];
    }

    #[DataProvider('provideActionsOfAChildOfAForeignParentAreRejectedCases')]
    public function testActionsOfAChildOfAForeignParentAreRejected(string $url): void
    {
        $client = static::createClient();
        $client->catchExceptions(false);

        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('There is no association between');

        $client->request(Request::METHOD_GET, $url);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideActionsOfAChildOfAForeignParentAreRejectedCases(): iterable
    {
        yield 'show' => ['/admin/tests/app/foo/test_id/bar/orphan/baz/test_id/show'];
        yield 'edit' => ['/admin/tests/app/foo/test_id/bar/orphan/baz/test_id/edit'];
        yield 'delete' => ['/admin/tests/app/foo/test_id/bar/orphan/baz/test_id/delete'];
        yield 'list' => ['/admin/tests/app/foo/test_id/bar/orphan/baz/list'];
        yield 'create' => ['/admin/tests/app/foo/test_id/bar/orphan/baz/create'];
        yield 'export' => ['/admin/tests/app/foo/test_id/bar/orphan/baz/export?format=csv'];
    }

    public function testBatchOfAChildOfAForeignParentIsRejected(): void
    {
        $client = static::createClient();

        $crawler = $client->request(Request::METHOD_GET, '/admin/tests/app/foo/test_id/bar/test_id/baz/list');
        static::assertSame(Response::HTTP_OK, $client->getResponse()->getStatusCode());
        $csrfToken = $crawler->selectButton('OK')->form()->getValues()['_vivace_csrf_token'];

        $client->catchExceptions(false);

        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('There is no association between');

        $client->request(Request::METHOD_POST, '/admin/tests/app/foo/test_id/bar/orphan/baz/batch', [
            'data' => json_encode(['action' => 'delete', 'all_elements' => true], \JSON_THROW_ON_ERROR),
            'confirmation' => 'ok',
            '_vivace_csrf_token' => $csrfToken,
        ]);
    }
}
