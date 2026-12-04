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

namespace Vivace\AdminORMBundle\Tests\Fixtures\Entity;

final class SimpleEntity
{
    private ?int $schmeckles = null;

    private ?string $multiWordProperty = null;

    public function getSchmeckles(): ?int
    {
        return $this->schmeckles;
    }

    public function setSchmeckles(?int $value): void
    {
        $this->schmeckles = $value;
    }

    public function getMultiWordProperty(): ?string
    {
        return $this->multiWordProperty;
    }

    public function setMultiWordProperty(?string $value): void
    {
        $this->multiWordProperty = $value;
    }
}
