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

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Vivace\AdminORMBundle\Filter\BooleanFilter;
use Vivace\AdminORMBundle\Filter\CallbackFilter;
use Vivace\AdminORMBundle\Filter\ChoiceFilter;
use Vivace\AdminORMBundle\Filter\ClassFilter;
use Vivace\AdminORMBundle\Filter\CountFilter;
use Vivace\AdminORMBundle\Filter\DateFilter;
use Vivace\AdminORMBundle\Filter\DateRangeFilter;
use Vivace\AdminORMBundle\Filter\DateTimeFilter;
use Vivace\AdminORMBundle\Filter\DateTimeRangeFilter;
use Vivace\AdminORMBundle\Filter\EmptyFilter;
use Vivace\AdminORMBundle\Filter\ModelAutocompleteFilter;
use Vivace\AdminORMBundle\Filter\ModelFilter;
use Vivace\AdminORMBundle\Filter\NullFilter;
use Vivace\AdminORMBundle\Filter\NumberFilter;
use Vivace\AdminORMBundle\Filter\StringFilter;
use Vivace\AdminORMBundle\Filter\StringListFilter;
use Vivace\AdminORMBundle\Filter\TimeFilter;
use Vivace\AdminORMBundle\Filter\UidFilter;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.orm.filter.type.boolean', BooleanFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_boolean'])

        ->set('vivace.admin.orm.filter.type.callback', CallbackFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_callback'])

        ->set('vivace.admin.orm.filter.type.choice', ChoiceFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_choice'])

        ->set('vivace.admin.orm.filter.type.class', ClassFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_class'])

        ->set('vivace.admin.orm.filter.type.count', CountFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_count'])

        ->set('vivace.admin.orm.filter.type.date', DateFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_date'])

        ->set('vivace.admin.orm.filter.type.date_range', DateRangeFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_date_range'])

        ->set('vivace.admin.orm.filter.type.datetime', DateTimeFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_datetime'])

        ->set('vivace.admin.orm.filter.type.datetime_range', DateTimeRangeFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_datetime_range'])

        ->set('vivace.admin.orm.filter.type.empty', EmptyFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_empty'])

        ->set('vivace.admin.orm.filter.type.model', ModelFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_model'])

        ->set('vivace.admin.orm.filter.type.null', NullFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_null'])

        ->set('vivace.admin.orm.filter.type.number', NumberFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_number'])

        ->set('vivace.admin.orm.filter.type.string', StringFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_string'])

        ->set('vivace.admin.orm.filter.type.string_list', StringListFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_string_list'])

        ->set('vivace.admin.orm.filter.type.time', TimeFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_time'])

        ->set('vivace.admin.orm.filter.type.uid', UidFilter::class)
            ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_uid']);

    /*
     * NEXT_MAJOR: Remove this service definition.
     */
    $containerConfigurator->services()->set('vivace.admin.orm.filter.type.model_autocomplete', ModelAutocompleteFilter::class)
        ->tag('vivace.admin.filter.type', ['alias' => 'doctrine_orm_model_autocomplete']);
};
