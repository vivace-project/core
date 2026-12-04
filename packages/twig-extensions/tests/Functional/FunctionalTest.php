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

namespace Vivace\Twig\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class FunctionalTest extends WebTestCase
{
    public function testRenderFlashes(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        static::assertSame(200, $client->getResponse()->getStatusCode());

        restore_exception_handler();
    }
}
