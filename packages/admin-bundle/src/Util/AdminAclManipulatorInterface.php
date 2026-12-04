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
use Symfony\Component\Security\Acl\Model\MutableAclInterface;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Security\Handler\AclSecurityHandlerInterface;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */
interface AdminAclManipulatorInterface
{
    /**
     * Batch configure the ACLs for all objects handled by an Admin.
     *
     * @param AdminInterface<object> $admin
     */
    public function configureAcls(OutputInterface $output, AdminInterface $admin): void;

    /**
     * Add the class ACE's to the admin ACL.
     *
     * @param AdminInterface<object> $admin
     *
     * @return bool TRUE if admin class ACEs are added, FALSE if not
     */
    public function addAdminClassAces(
        OutputInterface $output,
        MutableAclInterface $acl,
        AclSecurityHandlerInterface $securityHandler,
        AdminInterface $admin,
    ): bool;
}
