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

use Symfony\Component\Form\Extension\Core\Type\DateType;
use Vivace\AdminBundle\Filter\Model\FilterData;
use Vivace\AdminORMBundle\Datagrid\ProxyQuery;
use Vivace\AdminORMBundle\Filter\DateFilter;

/**
 * @author Ennio Wolsink <ennio@rimote.nl>
 */
final class DateFilterTest extends FilterTestCase
{
    public function testEmpty(): void
    {
        $filter = new DateFilter();
        $filter->initialize('field_name', ['field_options' => ['class' => 'FooBar']]);

        $proxyQuery = new ProxyQuery($this->createQueryBuilderStub());

        $filter->filter($proxyQuery, 'alias', 'field', FilterData::fromArray([]));

        self::assertSameQuery([], $proxyQuery);
        static::assertFalse($filter->isActive());
    }

    public function testGetType(): void
    {
        $filter = new DateFilter();
        $filter->initialize('foo');

        static::assertSame(DateType::class, $filter->getFieldType());
    }

    public function testFilterRecordsWholeDay(): void
    {
        $filter = new DateFilter();
        $filter->initialize('field_name', ['field_options' => ['class' => 'FooBar']]);

        $proxyQuery = new ProxyQuery($this->createQueryBuilderStub());
        $filter->filter($proxyQuery, 'alias', 'field', FilterData::fromArray(['value' => new \DateTime()]));

        self::assertSameQuery([
            'WHERE alias.field < :field_name_0',
            'WHERE alias.field >= :field_name_1',
        ], $proxyQuery);
        static::assertTrue($filter->isActive());

        $builder = $proxyQuery->getQueryBuilder();
        static::assertInstanceOf(TestQueryBuilder::class, $builder);
        static::assertCount(2, $builder->queryParameters);
    }
}
