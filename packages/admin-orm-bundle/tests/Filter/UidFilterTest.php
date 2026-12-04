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

namespace Vivace\AdminORMBundle\Tests\Filter;

use Vivace\AdminBundle\Filter\Model\FilterData;
use Vivace\AdminORMBundle\Datagrid\ProxyQuery;
use Vivace\AdminORMBundle\Filter\UidFilter;

final class UidFilterTest extends FilterTestCase
{
    public function testSearchEnabled(): void
    {
        $filter = new UidFilter();
        $filter->initialize('field_name');
        static::assertFalse($filter->isSearchEnabled());

        $filter = new UidFilter();
        $filter->initialize('field_name', ['global_search' => true]);
        static::assertTrue($filter->isSearchEnabled());
    }

    public function testEmpty(): void
    {
        $filter = new UidFilter();
        $filter->initialize('field_name');

        $proxyQuery = new ProxyQuery($this->createQueryBuilderStub());

        $filter->filter($proxyQuery, 'alias', 'field', FilterData::fromArray([]));
        $filter->filter($proxyQuery, 'alias', 'field', FilterData::fromArray(['value' => '']));

        self::assertSameQuery([], $proxyQuery);
        static::assertFalse($filter->isActive());
    }
}
