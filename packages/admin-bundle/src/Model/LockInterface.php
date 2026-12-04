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

namespace Vivace\AdminBundle\Model;

use Vivace\AdminBundle\Exception\LockException;

/**
 * @author Emmanuel Vella <vella.emmanuel@gmail.com>
 *
 * @phpstan-template T of object
 * @phpstan-extends ModelManagerInterface<T>
 */
interface LockInterface extends ModelManagerInterface
{
    /**
     * @return mixed
     *
     * @phpstan-param T $object
     */
    public function getLockVersion(object $object);

    /**
     * @throws LockException
     *
     * @phpstan-param T $object
     */
    public function lock(object $object, ?int $expectedVersion): void;
}
