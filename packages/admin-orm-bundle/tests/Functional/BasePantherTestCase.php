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

use Symfony\Component\Panther\Client;
use Symfony\Component\Panther\PantherTestCase;

abstract class BasePantherTestCase extends PantherTestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        // The timeouts are options of the manager, the only ones that reach php-webdriver with Firefox. Firefox can
        // take longer to start on a CI runner than the 30 seconds php-webdriver 1.8 waits by default.
        $this->client = static::createPantherClient([
            'browser' => PantherTestCase::FIREFOX,
        ], [], [
            'connection_timeout_in_ms' => 5000,
            'request_timeout_in_ms' => 180000,
        ]);
    }
}
