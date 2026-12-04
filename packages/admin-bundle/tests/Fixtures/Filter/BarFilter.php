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

namespace Vivace\AdminBundle\Tests\Fixtures\Filter;

use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
use Vivace\AdminBundle\Filter\Filter;
use Vivace\AdminBundle\Filter\Model\FilterData;

final class BarFilter extends Filter
{
    public function apply(ProxyQueryInterface $query, FilterData $filterData): void
    {
    }

    public function getDefaultOptions(): array
    {
        return ['bar' => 'bar'];
    }

    /**
     * @return array<string, mixed>
     */
    public function getFormOptions(): array
    {
        return ['label' => 'label'];
    }
}
