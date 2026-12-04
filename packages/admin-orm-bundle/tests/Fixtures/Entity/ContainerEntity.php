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

final class ContainerEntity
{
    public ?int $plainField = null;

    public function __construct(
        private AssociatedEntity $associatedEntity,
        public EmbeddedEntity $embeddedEntity,
    ) {
    }

    public function getAssociatedEntity(): AssociatedEntity
    {
        return $this->associatedEntity;
    }
}
