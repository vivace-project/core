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
use Vivace\AdminBundle\Datagrid\DatagridInterface;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

/**
 * NEXT_MAJOR: Avoid extending deprecated BuilderInterface.
 *
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * @phpstan-template T of \Vivace\AdminBundle\Datagrid\ProxyQueryInterface
 */
interface DatagridBuilderInterface extends BuilderInterface
{
    /**
     * @phpstan-param DatagridInterface<T> $datagrid
     * @phpstan-param class-string|null    $type
     */
    public function addFilter(
        DatagridInterface $datagrid,
        ?string $type,
        FieldDescriptionInterface $fieldDescription,
    ): void;

    /**
     * @param AdminInterface<object> $admin
     * @param array<string, mixed>   $values
     *
     * @phpstan-return DatagridInterface<T>
     */
    public function getBaseDatagrid(AdminInterface $admin, array $values = []): DatagridInterface;
}
