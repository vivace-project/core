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

namespace Vivace\Form\Tests\Type;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vivace\Form\Type\CollectionType;

final class CollectionTypeTest extends TypeTestCase
{
    public function testGetDefaultOptions(): void
    {
        $type = new CollectionType();

        $type->configureOptions($optionResolver = new OptionsResolver());

        $options = $optionResolver->resolve();

        static::assertFalse($options['modifiable']);
        static::assertSame(TextType::class, $options['type']);
        static::assertCount(0, $options['type_options']);
        static::assertSame('link_add', $options['btn_add']);
        static::assertSame('VivaceFormBundle', $options['btn_catalogue']);
        static::assertNull($options['pre_bind_data_callback']);
    }
}
