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

namespace Vivace\AdminBundle\Form\Type\Filter;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType as FormNumberType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vivace\AdminBundle\Form\Type\Operator\NumberOperatorType;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * NEXT_MAJOR: Remove this form.
 *
 * @deprecated since vivace-project/admin-bundle version 4.14 use the FilterDataType instead
 */
final class NumberType extends AbstractType
{
    public function getBlockPrefix(): string
    {
        return 'vivace_type_filter_number';
    }

    public function getParent(): string
    {
        return FilterDataType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'operator_type' => NumberOperatorType::class,
            'field_type' => FormNumberType::class,
            'field_options' => [],
        ]);
    }
}
