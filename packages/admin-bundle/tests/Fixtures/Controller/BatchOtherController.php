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

namespace Vivace\AdminBundle\Tests\Fixtures\Controller;

use Symfony\Component\HttpFoundation\Response;
use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;

final class BatchOtherController
{
    /**
     * @param ProxyQueryInterface<object> $aCustomNameForTheProxyQuery
     */
    public function batchAction(ProxyQueryInterface $aCustomNameForTheProxyQuery): Response
    {
        return new Response('Other Controller');
    }
}
