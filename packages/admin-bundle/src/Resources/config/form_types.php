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

use Symfony\Component\Form\Extension\Core\Type\ChoiceType as SymfonyChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Vivace\AdminBundle\Form\DataTransformer\BooleanToStringTransformer;
use Vivace\AdminBundle\Form\DataTransformerResolver;
use Vivace\AdminBundle\Form\Extension\ChoiceTypeExtension;
use Vivace\AdminBundle\Form\Extension\CollectionTypeExtension;
use Vivace\AdminBundle\Form\Extension\Field\Type\FormTypeFieldExtension;
use Vivace\AdminBundle\Form\Extension\Field\Type\MopaCompatibilityTypeFieldExtension;
use Vivace\AdminBundle\Form\Type\AdminType;
use Vivace\AdminBundle\Form\Type\ChoiceFieldMaskType;
use Vivace\AdminBundle\Form\Type\CollectionType;
use Vivace\AdminBundle\Form\Type\Filter\ChoiceType;
use Vivace\AdminBundle\Form\Type\Filter\DateRangeType;
use Vivace\AdminBundle\Form\Type\Filter\DateTimeRangeType;
use Vivace\AdminBundle\Form\Type\Filter\DateTimeType;
use Vivace\AdminBundle\Form\Type\Filter\DateType;
use Vivace\AdminBundle\Form\Type\Filter\DefaultType;
use Vivace\AdminBundle\Form\Type\Filter\NumberType;
use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;
use Vivace\AdminBundle\Form\Type\ModelHiddenType;
use Vivace\AdminBundle\Form\Type\ModelListType;
use Vivace\AdminBundle\Form\Type\ModelReferenceType;
use Vivace\AdminBundle\Form\Type\ModelType;
use Vivace\Form\Type\CollectionType as VivaceCollectionType;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.form.type.admin', AdminType::class)
            ->tag('form.type', ['alias' => 'vivace_type_admin'])
            ->args([
                service('vivace.admin.helper'),
            ])

        ->set('vivace.admin.form.type.model_choice', ModelType::class)
            ->tag('form.type', ['alias' => 'vivace_type_model'])
            ->args([
                service('property_accessor'),
            ])

        ->set('vivace.admin.form.type.model_list', ModelListType::class)
            ->tag('form.type', ['alias' => 'vivace_type_model_list'])

        ->set('vivace.admin.form.type.model_reference', ModelReferenceType::class)
            ->tag('form.type', ['alias' => 'vivace_type_model_reference'])

        ->set('vivace.admin.form.type.model_hidden', ModelHiddenType::class)
            ->tag('form.type', ['alias' => 'vivace_type_model_hidden'])

        ->set('vivace.admin.form.type.model_autocomplete', ModelAutocompleteType::class)
            ->tag('form.type', ['alias' => 'vivace_type_model_autocomplete'])

        ->set('vivace.admin.form.type.collection', CollectionType::class)
            ->tag('form.type', ['alias' => 'vivace_type_native_collection'])

        ->set('vivace.admin.doctrine_orm.form.type.choice_field_mask', ChoiceFieldMaskType::class)
            ->tag('form.type', ['alias' => 'vivace_type_choice_field_mask'])

        ->set('vivace.admin.form.extension.field', FormTypeFieldExtension::class)
            ->tag('form.type_extension', [
                'alias' => 'form',
                'extended_type' => FormType::class,
            ])
            ->args([
                abstract_arg('default classes'),
                abstract_arg('default options'),
            ])

        ->set('vivace.admin.form.extension.field.mopa', MopaCompatibilityTypeFieldExtension::class)
            ->tag('form.type_extension', [
                'alias' => 'form',
                'extended_type' => FormType::class,
            ])

        ->set('vivace.admin.form.extension.choice', ChoiceTypeExtension::class)
            ->tag('form.type_extension', [
                'alias' => 'choice',
                'extended_type' => SymfonyChoiceType::class,
            ])

        ->set('vivace.admin.form.extension.collection', CollectionTypeExtension::class)
            ->tag('form.type_extension', [
                'extended_type' => VivaceCollectionType::class,
            ])

        // NEXT_MAJOR: Remove this service definition.
        ->set('vivace.admin.form.filter.type.number', NumberType::class)
            ->tag('form.type', ['alias' => 'vivace_type_filter_number'])

        // NEXT_MAJOR: Remove this service definition.
        ->set('vivace.admin.form.filter.type.choice', ChoiceType::class)
            ->tag('form.type', ['alias' => 'vivace_type_filter_choice'])

        // NEXT_MAJOR: Remove this service definition.
        ->set('vivace.admin.form.filter.type.default', DefaultType::class)
            ->tag('form.type', ['alias' => 'vivace_type_filter_default'])

        // NEXT_MAJOR: Remove this service definition.
        ->set('vivace.admin.form.filter.type.date', DateType::class)
            ->tag('form.type', ['alias' => 'vivace_type_filter_date'])

        // NEXT_MAJOR: Remove this service definition.
        ->set('vivace.admin.form.filter.type.daterange', DateRangeType::class)
            ->tag('form.type', ['alias' => 'vivace_type_filter_date_range'])

        // NEXT_MAJOR: Remove this service definition.
        ->set('vivace.admin.form.filter.type.datetime', DateTimeType::class)
            ->tag('form.type', ['alias' => 'vivace_type_filter_datetime'])

        // NEXT_MAJOR: Remove this service definition.
        ->set('vivace.admin.form.filter.type.datetime_range', DateTimeRangeType::class)
            ->tag('form.type', ['alias' => 'vivace_type_filter_datetime_range'])

        ->set('vivace.admin.form.data_transformer.boolean_to_string', BooleanToStringTransformer::class)
            ->args([
                1,
            ])

        ->set('vivace.admin.form.data_transformer_resolver', DataTransformerResolver::class)
            ->call('addCustomGlobalTransformer', [
                'boolean',
                service('vivace.admin.form.data_transformer.boolean_to_string'),
            ]);
};
