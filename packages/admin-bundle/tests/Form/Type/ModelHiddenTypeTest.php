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

namespace Vivace\AdminBundle\Tests\Form\Type;

use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vivace\AdminBundle\Form\Type\ModelHiddenType;
use Vivace\AdminBundle\Model\ModelManagerInterface;

final class ModelHiddenTypeTest extends TypeTestCase
{
    public function testGetDefaultOptions(): void
    {
        $type = new ModelHiddenType();
        $modelManager = static::createStub(ModelManagerInterface::class);
        $optionResolver = new OptionsResolver();

        $type->configureOptions($optionResolver);

        $options = $optionResolver->resolve(['model_manager' => $modelManager, 'class' => '\Foo']);

        static::assertInstanceOf(ModelManagerInterface::class, $options['model_manager']);
        static::assertSame($modelManager, $options['model_manager']);
        static::assertSame('\Foo', $options['class']);
        static::assertFalse($options['strict']);
    }

    public function testGetBlockPrefix(): void
    {
        $type = new ModelHiddenType();
        static::assertSame('vivace_type_model_hidden', $type->getBlockPrefix());
    }

    public function testGetParent(): void
    {
        $type = new ModelHiddenType();
        static::assertSame(HiddenType::class, $type->getParent());
    }
}
