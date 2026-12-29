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

use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormExtensionInterface;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\PreloadedExtension;
use Vivace\AdminBundle\Form\Extension\ChoiceTypeExtension;
use Vivace\AdminBundle\Tests\Fixtures\Enum\Shape;

final class FormChoiceWidgetTest extends BaseWidgetTestCase
{
    protected $type = 'form';

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function testLabelRendering(): void
    {
        $choices = array_flip(['some', 'choices']);

        $choice = $this->factory->create(
            $this->getChoiceClass(),
            null,
            $this->getDefaultOption() + [
                'multiple' => true,
                'expanded' => true,
            ] + compact('choices')
        );

        $html = $this->renderWidget($choice->createView());

        // TODO: Remove this adapter when dropping support for Symfony < 7.
        $html = str_replace('value="0" />', 'value="0">', $html);

        static::assertStringContainsString(
            '<li><div class="checkbox"><label><input type="checkbox" id="choice_0" name="choice[]" value="0"><span class="control-label__text">[trans]some[/trans]</span></label></div></li>',
            $this->cleanHtmlWhitespace($html)
        );
    }

    public function testSortableChoicesPassTheirValuesAndLabels(): void
    {
        $choice = $this->factory->create($this->getChoiceClass(), [2, 1], [
            'sortable' => true,
            'multiple' => true,
            'choices' => ['One' => 1, 'Two' => 2, 'Others' => ['Three' => 3, 'More' => ['Four' => 4]]],
        ]);

        $html = $this->renderWidget($choice->createView());

        // The script finds the selected choices by the values in the hidden input, strings in the saved order; the data
        // of a choice may be an object that cannot be encoded.
        static::assertStringContainsString('value="2,1"', $html);
        static::assertStringContainsString('[{"value":"1","label":"One"},{"value":"2","label":"Two"},{"value":"3","label":"Three"},{"value":"4","label":"Four"}]', $html);
    }

    public function testSortableChoicesPassNoDataThatCannotBeEncoded(): void
    {
        $choice = $this->factory->create($this->getChoiceClass(), [Shape::Square], [
            'sortable' => true,
            'multiple' => true,
            'choices' => Shape::cases(),
            'choice_value' => static fn (?Shape $shape): ?string => $shape?->name,
            'choice_label' => static fn (Shape $shape): string => $shape->name,
        ]);

        $html = $this->renderWidget($choice->createView());

        static::assertStringContainsString('value="Square"', $html);
        static::assertStringContainsString('[{"value":"Circle","label":"Circle"},{"value":"Square","label":"Square"}]', $html);
    }

    public function testDefaultValueRendering(): void
    {
        $choice = $this->factory->create(
            $this->getChoiceClass(),
            null,
            $this->getDefaultOption()
        );

        $html = $this->renderWidget($choice->createView());

        static::assertStringContainsString(
            '<option value="" selected="selected">[trans]Choose an option[/trans]</option>',
            $this->cleanHtmlWhitespace($html)
        );
    }

    public function testRequiredIsDisabledForEmptyPlaceholder(): void
    {
        $choice = $this->factory->create(
            $this->getChoiceClass(),
            null,
            $this->getRequiredOption()
        );

        $html = $this->renderWidget($choice->createView());

        static::assertStringNotContainsString(
            'required="required"',
            $this->cleanHtmlWhitespace($html)
        );
    }

    public function testRequiredIsEnabledIfPlaceholderIsSet(): void
    {
        $choice = $this->factory->create(
            $this->getChoiceClass(),
            null,
            array_merge($this->getRequiredOption(), $this->getDefaultOption())
        );

        $html = $this->renderWidget($choice->createView());

        static::assertStringContainsString(
            'required="required"',
            $this->cleanHtmlWhitespace($html)
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function getRequiredOption(): array
    {
        return ['required' => true];
    }

    /**
     * @return FormExtensionInterface[]
     */
    protected function getExtensions(): array
    {
        return [
            new PreloadedExtension([], [ChoiceType::class => [new ChoiceTypeExtension()]]),
        ];
    }

    /**
     * @return class-string<FormTypeInterface>
     */
    protected function getChoiceClass(): string
    {
        return ChoiceType::class;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getDefaultOption(): array
    {
        return [
            'placeholder' => 'Choose an option',
        ];
    }
}
