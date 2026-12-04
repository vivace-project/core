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

namespace Vivace\AdminORMBundle\Tests\Fixtures\Entity\Embeddable;

final class SubEmbeddedEntity
{
    private ?bool $plainField = null;

    public function setPlainField(bool $plainField): void
    {
        $this->plainField = $plainField;
    }

    public function getPlaingField(): ?bool
    {
        return $this->plainField;
    }
}
