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

namespace Vivace\AdminBundle\Tests\Util;

use PHPUnit\Framework\TestCase;
use Vivace\AdminBundle\Exception\AbstractClassException;
use Vivace\AdminBundle\Tests\Fixtures\Entity\AbstractEntity;
use Vivace\AdminBundle\Tests\Fixtures\Entity\Bar;
use Vivace\AdminBundle\Util\Instantiator;

/**
 * @author Morgan Abraham <morgan@geekimo.me>
 */
final class InstantiatorTest extends TestCase
{
    public function testAbstractClassThrowsException(): void
    {
        $this->expectException(AbstractClassException::class);

        Instantiator::instantiate(AbstractEntity::class);
    }

    public function testNotAbstractClassDoesntThrowsException(): void
    {
        static::assertInstanceOf(Bar::class, Instantiator::instantiate(Bar::class));
    }
}
