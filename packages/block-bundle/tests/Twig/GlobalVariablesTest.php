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

namespace Vivace\BlockBundle\Tests\Twig;

use PHPUnit\Framework\TestCase;
use Vivace\BlockBundle\Twig\GlobalVariables;

final class GlobalVariablesTest extends TestCase
{
    public function testGlobalVariables(): void
    {
        $variables = new GlobalVariables([]);

        static::assertSame([], $variables->getTemplates());
    }
}
