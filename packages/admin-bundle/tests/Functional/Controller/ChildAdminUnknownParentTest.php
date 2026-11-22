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

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The parent of a child admin is only applied as filter. With an unknown parent id the filter value can't
 * be resolved and the filter adds no condition, so every action using the datagrid has to make sure the
 * parent exists first, like the list action does.
 */
final class ChildAdminUnknownParentTest extends WebTestCase
{
    protected function tearDown(): void
    {
        restore_exception_handler();

        parent::tearDown();
    }

    public function testListWithUnknownParent(): void
    {
        $client = static::createClient();
        $client->request(Request::METHOD_GET, '/admin/tests/app/foo/does-not-exist/bar/list');

        self::assertStatusCode(Response::HTTP_NOT_FOUND, $client);
    }

    public function testBatchWithUnknownParent(): void
    {
        $client = static::createClient();

        $crawler = $client->request(Request::METHOD_GET, '/admin/tests/app/foo/test_id/bar/list');
        self::assertStatusCode(Response::HTTP_OK, $client);
        $csrfToken = $crawler->selectButton('OK')->form()->getValues()['_vivace_csrf_token'];

        $client->request(Request::METHOD_POST, '/admin/tests/app/foo/does-not-exist/bar/batch', [
            'data' => json_encode(['action' => 'delete', 'all_elements' => true], \JSON_THROW_ON_ERROR),
            'confirmation' => 'ok',
            '_vivace_csrf_token' => $csrfToken,
        ]);

        self::assertStatusCode(Response::HTTP_NOT_FOUND, $client);
    }

    public function testExportWithUnknownParent(): void
    {
        $client = static::createClient();
        $client->request(Request::METHOD_GET, '/admin/tests/app/foo/does-not-exist/bar/export', ['format' => 'csv']);

        self::assertStatusCode(Response::HTTP_NOT_FOUND, $client);
    }

    private static function assertStatusCode(int $expected, KernelBrowser $client): void
    {
        $response = $client->getResponse();

        static::assertSame(
            $expected,
            $response->getStatusCode(),
            \sprintf('Unexpected response: %s', substr(trim((string) preg_replace('/\s+/', ' ', (string) $response->getContent())), 0, 500))
        );
    }
}
