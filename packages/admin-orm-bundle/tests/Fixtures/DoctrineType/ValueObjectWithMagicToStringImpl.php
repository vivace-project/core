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

namespace Vivace\AdminORMBundle\Tests\Fixtures\DoctrineType;

final class ValueObjectWithMagicToStringImpl implements \Stringable
{
    public function __construct(private string $uuid)
    {
    }

    public function __toString(): string
    {
        return $this->uuid;
    }

    public function getValue(): string
    {
        return $this->uuid;
    }
}
