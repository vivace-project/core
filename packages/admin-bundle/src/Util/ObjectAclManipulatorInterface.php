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

namespace Vivace\AdminBundle\Util;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Security\Acl\Domain\UserSecurityIdentity;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Exception\ModelManagerThrowable;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */
interface ObjectAclManipulatorInterface
{
    /**
     * Batch configure the ACLs for all objects handled by an Admin.
     *
     * @param AdminInterface<object> $admin
     *
     * @throws ModelManagerThrowable
     */
    public function batchConfigureAcls(
        OutputInterface $output,
        AdminInterface $admin,
        ?UserSecurityIdentity $securityIdentity = null,
    ): void;
}
