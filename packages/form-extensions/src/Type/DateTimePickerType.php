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

namespace Vivace\Form\Type;

use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

/**
 * @author Hugo Briand <briand@ekino.com>
 */
final class DateTimePickerType extends BasePickerType
{
    public function getParent(): string
    {
        return DateTimeType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'vivace_type_datetime_picker';
    }

    protected function getCommonDefaults(): array
    {
        return array_merge(parent::getCommonDefaults(), [
            'format' => DateTimeType::DEFAULT_DATE_FORMAT,
        ]);
    }

    protected function getCommonDatepickerDefaults(): array
    {
        return array_merge_recursive(parent::getCommonDatepickerDefaults(), [
            'display' => [
                'components' => [
                    'seconds' => true,
                ],
            ],
        ]);
    }
}
