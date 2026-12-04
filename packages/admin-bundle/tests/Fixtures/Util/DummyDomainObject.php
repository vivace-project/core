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

namespace Vivace\AdminBundle\Tests\Fixtures\Util;

use Symfony\Component\Security\Acl\Model\DomainObjectInterface;

final class DummyDomainObject implements DomainObjectInterface
{
    public function getObjectIdentifier(): string
    {
        return 'id';
    }
}
