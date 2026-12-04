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

namespace Vivace\AdminBundle\Tests\Form\Type\Filter;

use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use Vivace\AdminBundle\Form\Type\Filter\DateRangeType;

/**
 * NEXT_MAJOR: Remove this class.
 */
#[IgnoreDeprecations]
final class DateRangeTypeTest extends BaseTypeTestCase
{
    public function testDefaultOptions(): void
    {
        $form = $this->factory->create($this->getTestedType());

        $view = $form->createView();

        static::assertFalse($view->children['type']->vars['required']);
        static::assertFalse($view->children['value']->vars['required']);
    }

    protected function getTestedType(): string
    {
        return DateRangeType::class;
    }
}
