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

namespace Vivace\AdminBundle\Request;

use Symfony\Component\HttpFoundation\Request;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Exception\AdminCodeNotFoundException;

interface AdminFetcherInterface
{
    /**
     * @throws \InvalidArgumentException  if the admin code is not found in the request
     * @throws AdminCodeNotFoundException if no admin was found for the admin code provided
     *
     * @return AdminInterface<object>
     */
    public function get(Request $request): AdminInterface;
}
