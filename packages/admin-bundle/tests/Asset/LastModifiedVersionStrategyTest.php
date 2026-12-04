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

namespace Vivace\AdminBundle\Tests\Asset;

use PHPUnit\Framework\TestCase;
use Vivace\AdminBundle\Asset\LastModifiedVersionStrategy;

final class LastModifiedVersionStrategyTest extends TestCase
{
    public function testApplyVersion(): void
    {
        $projectDir = sys_get_temp_dir();
        $strategy = new LastModifiedVersionStrategy($projectDir, '/');

        touch($projectDir.'/asset.js', $mtime = time());
        static::assertSame('asset.js?v='.$mtime, $strategy->applyVersion('asset.js'));
        static::assertSame('asset.js?foo=bar&v='.$mtime, $strategy->applyVersion('asset.js?foo=bar'));
    }
}
