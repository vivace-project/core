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

namespace Vivace\Form\Tests\Fixtures\Type;

use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Vivace\Form\Type\BasePickerType;

final class DummyPickerType extends BasePickerType
{
    public function getName(): string
    {
        return 'base_picker_test';
    }

    protected function getDefaultFormat(): string
    {
        return DateTimeType::HTML5_FORMAT;
    }
}
