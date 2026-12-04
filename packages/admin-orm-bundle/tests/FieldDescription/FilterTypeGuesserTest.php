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

namespace Vivace\AdminORMBundle\Tests\FieldDescription;

use Doctrine\ORM\Mapping\ClassMetadata;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Guess\Guess;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
use Vivace\AdminBundle\Form\Type\Operator\EqualOperatorType;
use Vivace\AdminORMBundle\FieldDescription\FilterTypeGuesser;
use Vivace\AdminORMBundle\Filter\BooleanFilter;
use Vivace\AdminORMBundle\Filter\ChoiceFilter;
use Vivace\AdminORMBundle\Filter\DateFilter;
use Vivace\AdminORMBundle\Filter\DateTimeFilter;
use Vivace\AdminORMBundle\Filter\ModelFilter;
use Vivace\AdminORMBundle\Filter\NumberFilter;
use Vivace\AdminORMBundle\Filter\StringFilter;
use Vivace\AdminORMBundle\Filter\TimeFilter;
use Vivace\AdminORMBundle\Tests\Fixtures\Entity\Enum\Suit;

final class FilterTypeGuesserTest extends TestCase
{
    private FilterTypeGuesser $guesser;

    protected function setUp(): void
    {
        $this->guesser = new FilterTypeGuesser();
    }

    /**
     * @param array<string, mixed> $expectedOptions
     *
     * @phpstan-param class-string $expectedType
     * @phpstan-param array<string, mixed> $fieldMapping
     */
    #[DataProvider('provideGuessCases')]
    public function testGuess(
        int|string|null $mappingType,
        string $expectedType,
        array $expectedOptions,
        int $expectedConfidence,
        array $fieldMapping = [],
    ): void {
        $fieldDescription = static::createStub(FieldDescriptionInterface::class);
        $fieldDescription->method('getFieldName')->willReturn('foo');
        $fieldDescription->method('getMappingType')->willReturn($mappingType);
        $fieldDescription->method('getParentAssociationMappings')->willReturn([]);
        $fieldDescription->method('getTargetModel')->willReturn('Foo');
        $fieldDescription->method('getFieldMapping')->willReturn($fieldMapping);

        $guess = $this->guesser->guess($fieldDescription);

        static::assertSame($expectedType, $guess->getType());
        static::assertSame($expectedOptions, $guess->getOptions());
        static::assertSame($expectedConfidence, $guess->getConfidence());
    }

    /**
     * @phpstan-return iterable<array-key, array{0: int|string|null, 1: class-string, 2: array<string, mixed>, 3: int, 4?: array<string, mixed>}>
     */
    public static function provideGuessCases(): iterable
    {
        yield [
            null,
            StringFilter::class,
            ['field_name' => 'foo', 'parent_association_mappings' => []],
            Guess::LOW_CONFIDENCE,
        ];

        yield [
            'time',
            TimeFilter::class,
            ['field_name' => 'foo', 'parent_association_mappings' => []],
            Guess::HIGH_CONFIDENCE,
        ];

        yield [
            'boolean',
            BooleanFilter::class,
            ['field_name' => 'foo', 'parent_association_mappings' => []],
            Guess::HIGH_CONFIDENCE,
        ];

        yield [
            'datetime',
            DateTimeFilter::class,
            ['field_name' => 'foo', 'parent_association_mappings' => []],
            Guess::HIGH_CONFIDENCE,
        ];

        yield [
            'date',
            DateFilter::class,
            ['field_name' => 'foo', 'parent_association_mappings' => []],
            Guess::HIGH_CONFIDENCE,
        ];

        yield [
            'float',
            NumberFilter::class,
            ['field_name' => 'foo', 'parent_association_mappings' => []],
            Guess::MEDIUM_CONFIDENCE,
        ];

        yield [
            'integer',
            NumberFilter::class,
            ['field_name' => 'foo', 'parent_association_mappings' => [], 'field_type' => IntegerType::class],
            Guess::MEDIUM_CONFIDENCE,
        ];

        yield [
            'string',
            StringFilter::class,
            ['field_name' => 'foo', 'parent_association_mappings' => []],
            Guess::MEDIUM_CONFIDENCE,
        ];

        yield [
            'enum',
            ChoiceFilter::class,
            [
                'field_name' => 'foo',
                'parent_association_mappings' => [],
                'field_type' => EnumType::class,
                'field_options' => [
                    'class' => Suit::class,
                ],
            ],
            Guess::HIGH_CONFIDENCE,
            ['enumType' => Suit::class],
        ];

        yield [
            ClassMetadata::ONE_TO_ONE,
            ModelFilter::class,
            [
                'field_name' => 'foo',
                'parent_association_mappings' => [],
                'operator_type' => EqualOperatorType::class,
                'operator_options' => [],
                'field_type' => EntityType::class,
                'field_options' => ['class' => 'Foo'],
            ],
            Guess::HIGH_CONFIDENCE,
        ];

        yield [
            ClassMetadata::ONE_TO_MANY,
            ModelFilter::class,
            [
                'field_name' => 'foo',
                'parent_association_mappings' => [],
                'operator_type' => EqualOperatorType::class,
                'operator_options' => [],
                'field_type' => EntityType::class,
                'field_options' => ['class' => 'Foo'],
            ],
            Guess::HIGH_CONFIDENCE,
        ];
    }
}
