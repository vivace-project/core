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

namespace Vivace\AdminORMBundle\Tests\Functional;

use Symfony\Component\HttpFoundation\Request;

final class CompositePrimaryKeysTest extends BasePantherTestCase
{
    public function testListCompositePrimaryKeys(): void
    {
        $this->client->request(Request::METHOD_GET, '/admin/tests/app/car/list');

        self::assertSelectorTextContains('.box-footer', '1 / 1  -  3 results');
    }

    public function testListRelationsCompositePrimaryKeys(): void
    {
        $this->client->request(Request::METHOD_GET, '/admin/tests/app/item/list');

        self::assertSelectorTextContains('.box-footer', '1 / 1  -  3 results');
    }
}
