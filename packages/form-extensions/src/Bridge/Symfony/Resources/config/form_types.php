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

use Vivace\Form\Type\BooleanType;
use Vivace\Form\Type\CollectionType;
use Vivace\Form\Type\DatePickerType;
use Vivace\Form\Type\DateRangePickerType;
use Vivace\Form\Type\DateRangeType;
use Vivace\Form\Type\DateTimePickerType;
use Vivace\Form\Type\DateTimeRangePickerType;
use Vivace\Form\Type\DateTimeRangeType;
use Vivace\Form\Type\ImmutableArrayType;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.form.type.array', ImmutableArrayType::class)
            ->tag('form.type', ['alias' => 'vivace_type_immutable_array'])

        ->set('vivace.form.type.boolean', BooleanType::class)
            ->tag('form.type', ['alias' => 'vivace_type_boolean'])

        ->set('vivace.form.type.collection', CollectionType::class)
            ->tag('form.type', ['alias' => 'vivace_type_collection'])

        ->set('vivace.form.type.date_range', DateRangeType::class)
            ->tag('form.type', ['alias' => 'vivace_type_date_range'])

        ->set('vivace.form.type.datetime_range', DateTimeRangeType::class)
            ->tag('form.type', ['alias' => 'vivace_type_datetime_range'])

        ->set('vivace.form.type.date_picker', DatePickerType::class)
            ->tag('kernel.locale_aware')
            ->tag('form.type', ['alias' => 'vivace_type_date_picker'])
            ->args([
                service('vivace.form.date.javascript_format_converter'),
                param('kernel.default_locale'),
            ])

        ->set('vivace.form.type.datetime_picker', DateTimePickerType::class)
            ->tag('kernel.locale_aware')
            ->tag('form.type', ['alias' => 'vivace_type_datetime_picker'])
            ->args([
                service('vivace.form.date.javascript_format_converter'),
                param('kernel.default_locale'),
            ])

        ->set('vivace.form.type.date_range_picker', DateRangePickerType::class)
            ->tag('form.type', ['alias' => 'vivace_type_date_range_picker'])

        ->set('vivace.form.type.datetime_range_picker', DateTimeRangePickerType::class)
            ->tag('form.type', ['alias' => 'vivace_type_datetime_range_picker']);
};
