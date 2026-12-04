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

use Vivace\AdminORMBundle\Tests\Fixtures\Entity\Embeddable\EmbeddedEntity;

final class AssociatedEntity
{
    public function __construct(
        public EmbeddedEntity $embeddedEntity,
        private int $plainField,
    ) {
    }

    public function getPlainField(): int
    {
        return $this->plainField;
    }
}
