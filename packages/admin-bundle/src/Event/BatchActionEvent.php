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

namespace Vivace\AdminBundle\Event;

use Symfony\Contracts\EventDispatcher\Event;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;

/**
 * This event is sent by hook:
 *   - preBatchAction.
 *
 * You can register the listener to the event dispatcher by using:
 *   - vivace.admin.event.batch_action.pre_batch_action)
 *
 * @author Jochem Klaver <info@7ochem.nl>
 *
 * @phpstan-template T of object
 */
final class BatchActionEvent extends Event
{
    public const TYPE_PRE_BATCH_ACTION = 'pre_batch_action';

    /**
     * @var mixed[]
     */
    private array $idx;

    /**
     * @param mixed[] $idx
     *
     * @phpstan-param AdminInterface<T> $admin
     * @phpstan-param self::TYPE_* $type
     * @phpstan-param ProxyQueryInterface<T> $proxyQuery
     */
    public function __construct(
        private AdminInterface $admin,
        private string $type,
        private string $actionName,
        private ProxyQueryInterface $proxyQuery,
        array &$idx,
        private bool $allElements,
    ) {
        $this->idx = &$idx;
    }

    /**
     * @phpstan-return AdminInterface<T>
     */
    public function getAdmin(): AdminInterface
    {
        return $this->admin;
    }

    /**
     * @phpstan-return self::TYPE_*
     */
    public function getType(): string
    {
        return $this->type;
    }

    public function getActionName(): string
    {
        return $this->actionName;
    }

    /**
     * @return ProxyQueryInterface<T>
     */
    public function getProxyQuery(): ProxyQueryInterface
    {
        return $this->proxyQuery;
    }

    /**
     * @return mixed[]
     */
    public function &getIdx(): array
    {
        return $this->idx;
    }

    public function isAllElements(): bool
    {
        return $this->allElements;
    }
}
