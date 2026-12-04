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

namespace Vivace\AdminBundle\Tests\Filter;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Vivace\AdminBundle\Filter\FilterFactory;
use Vivace\AdminBundle\Filter\FilterInterface;
use Vivace\AdminBundle\Form\Type\Filter\FilterDataType;

final class FilterFactoryTest extends TestCase
{
    public function testUnknownClassType(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('No attached service to type named `stdClass`');

        $filter = new FilterFactory(new Container());
        $filter->create('test', \stdClass::class);
    }

    public function testClassType(): void
    {
        $container = new Container();
        $container
            ->set(FilterDataType::class, new FilterDataType());
        $filter = new FilterFactory($container);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'The service `Vivace\AdminBundle\Form\Type\Filter\FilterDataType` must implement `FilterInterface`'
        );

        $filter->create('test', FilterDataType::class);
    }

    public function testCreateFilter(): void
    {
        $filter = $this->createMock(FilterInterface::class);
        $filter->expects(static::once())
            ->method('initialize');

        $container = new Container();
        $fqcn = $filter::class;
        $container->set($fqcn, $filter);

        $filter = new FilterFactory($container);
        $filter->create('test', $fqcn);
    }
}
