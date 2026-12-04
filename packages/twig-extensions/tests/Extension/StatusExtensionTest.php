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

namespace Vivace\Twig\Tests\Extension;

use PHPUnit\Framework\TestCase;
use Twig\TwigFilter;
use Vivace\Twig\Extension\StatusExtension;

final class StatusExtensionTest extends TestCase
{
    public function testGetName(): void
    {
        $extension = new StatusExtension();
        static::assertSame('vivace_twig_status', $extension->getName());
    }

    public function testGetFilters(): void
    {
        $extension = new StatusExtension();
        $filters = $extension->getFilters();

        static::assertContainsOnlyInstancesOf(TwigFilter::class, $filters);
    }
}
