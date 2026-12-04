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
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\BCLayer\BCHelper;

final class AdminFetcher implements AdminFetcherInterface
{
    public function __construct(
        private Pool $pool,
    ) {
    }

    public function get(Request $request): AdminInterface
    {
        $adminCode = BCHelper::getFromRequest($request, '_vivace_admin');

        if (!\is_string($adminCode)) {
            $route = BCHelper::getFromRequest($request, '_route', '');
            \assert(\is_string($route));

            throw new \InvalidArgumentException(\sprintf(
                'There is no `_vivace_admin` defined for the current route `%s`.',
                $route
            ));
        }

        $admin = $this->pool->getAdminByAdminCode($adminCode);

        $rootAdmin = $admin;
        while ($rootAdmin->isChild()) {
            $rootAdmin->setCurrentChild(true);
            $rootAdmin = $rootAdmin->getParent();
        }

        $rootAdmin->setRequest($request);

        if (\is_string(BCHelper::getFromRequest($request, 'uniqid'))) {
            $admin->setUniqId(BCHelper::getFromRequest($request, 'uniqid'));
        }

        return $admin;
    }
}
