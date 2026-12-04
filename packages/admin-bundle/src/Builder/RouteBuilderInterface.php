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

namespace Vivace\AdminBundle\Builder;

use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Route\RouteCollectionInterface;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */
interface RouteBuilderInterface
{
    /**
     * @param AdminInterface<object> $admin
     */
    public function build(AdminInterface $admin, RouteCollectionInterface $collection): void;
}
