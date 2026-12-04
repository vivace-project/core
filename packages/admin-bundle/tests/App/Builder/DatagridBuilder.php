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

namespace Vivace\AdminBundle\Tests\App\Builder;

use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormFactoryInterface;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Builder\DatagridBuilderInterface;
use Vivace\AdminBundle\Datagrid\Datagrid;
use Vivace\AdminBundle\Datagrid\DatagridInterface;
use Vivace\AdminBundle\Datagrid\PagerInterface;
use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionCollection;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

/**
 * @phpstan-implements DatagridBuilderInterface<ProxyQueryInterface<object>>
 */
final class DatagridBuilder implements DatagridBuilderInterface
{
    /**
     * @param PagerInterface<ProxyQueryInterface<object>> $pager
     * @param ProxyQueryInterface<object>                 $proxyQuery
     */
    public function __construct(
        private FormFactoryInterface $formFactory,
        private PagerInterface $pager,
        private ProxyQueryInterface $proxyQuery,
    ) {
    }

    public function fixFieldDescription(FieldDescriptionInterface $fieldDescription): void
    {
    }

    public function addFilter(DatagridInterface $datagrid, ?string $type, FieldDescriptionInterface $fieldDescription): void
    {
    }

    public function getBaseDatagrid(AdminInterface $admin, array $values = []): DatagridInterface
    {
        return new Datagrid(
            $this->proxyQuery,
            new FieldDescriptionCollection(),
            $this->pager,
            $this->formFactory->createNamedBuilder('filter', FormType::class, [])
        );
    }
}
