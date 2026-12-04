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

namespace Vivace\AdminBundle\Tests\Form\Widget;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\FormExtensionInterface;
use Symfony\Component\Form\FormTypeGuesserInterface;
use Symfony\Component\Form\FormTypeInterface;
use Vivace\AdminBundle\Form\Extension\Field\Type\FormTypeFieldExtension;
use Vivace\AdminBundle\Form\Type\CollectionType;
use Vivace\AdminBundle\Tests\Fixtures\TestExtension;

final class FormVivaceNativeCollectionWidgetTest extends BaseWidgetTestCase
{
    protected $type = 'form';

    protected function setUp(): void
    {
        parent::setUp();
    }

    /**
     * @phpstan-return iterable<array{array<string, mixed>}>
     */
    public static function providePrototypeIsDeletableNoMatterTheShrinkabilityCases(): iterable
    {
        yield 'shrinkable collection' => [['allow_delete' => true]];
        yield 'unshrinkable collection' => [['allow_delete' => false]];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('providePrototypeIsDeletableNoMatterTheShrinkabilityCases')]
    public function testPrototypeIsDeletableNoMatterTheShrinkability(array $options): void
    {
        $choice = $this->factory->create(
            $this->getChoiceClass(),
            null,
            ['allow_add' => true] + $options
        );

        $html = $this->renderWidget($choice->createView());

        static::assertStringContainsString(
            'vivace-collection-delete',
            $this->cleanHtmlWhitespace($html)
        );
    }

    /**
     * @phpstan-return array<FormExtensionInterface>
     */
    protected function getExtensions(): array
    {
        $extensions = parent::getExtensions();
        $extension = new TestExtension(static::createStub(FormTypeGuesserInterface::class));

        $extension->addTypeExtension(new FormTypeFieldExtension([], [
            'form_type' => 'vertical',
        ]));
        $extensions[] = $extension;

        return $extensions;
    }

    /**
     * @return class-string<FormTypeInterface>
     */
    protected function getChoiceClass(): string
    {
        return CollectionType::class;
    }
}
