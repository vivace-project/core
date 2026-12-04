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
use Vivace\AdminBundle\Controller\CRUDController;
use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;

/**
 * BatchAdminController is used to test relevant batch action.
 *
 * @see ConfigureCRUDControllerListener
 *
 * @phpstan-extends CRUDController<object>
 */
final class BatchAdminController extends CRUDController
{
    /**
     * Returns true if $idx contains 123 and 456.
     *
     * @param string[] $idx
     */
    public function batchActionFooIsRelevant(array $idx, bool $allElements): bool|string
    {
        if (isset($idx[0], $idx[1]) && '123' === $idx[0] && '456' === $idx[1]) {
            return true;
        }

        if (isset($idx[0]) && '999' === $idx[0]) {
            return 'flash_foo_error';
        }

        return false;
    }

    /**
     * @param ProxyQueryInterface<object> $query
     */
    public function batchActionFoo(ProxyQueryInterface $query): Response
    {
        return new Response();
    }

    /**
     * @param string[] $idx
     *
     * @return true
     */
    public function batchActionBarIsRelevant(array $idx, bool $allElements): bool
    {
        return true;
    }

    /**
     * @param ProxyQueryInterface<object>|null $query
     */
    public function batchActionBar(?ProxyQueryInterface $query = null): Response
    {
        return new Response();
    }

    /**
     * @param string[] $idx
     */
    public function batchActionFooBarIsRelevant(array $idx, bool $allElements): void
    {
    }
}
