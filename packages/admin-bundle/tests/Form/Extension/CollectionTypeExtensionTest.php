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

namespace Vivace\AdminBundle\Tests\Form\Extension;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Forms;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
use Vivace\AdminBundle\Form\Extension\CollectionTypeExtension;
use Vivace\AdminBundle\Form\Extension\Field\Type\FormTypeFieldExtension;
use Vivace\AdminBundle\Form\Type\AdminType;
use Vivace\AdminBundle\Model\ModelManagerInterface;
use Vivace\AdminBundle\Tests\Fixtures\Entity\Foo;
use Vivace\Form\Type\CollectionType;

final class CollectionTypeExtensionTest extends TestCase
{
    /**
     * @var \ArrayObject<int, Foo>
     */
    private \ArrayObject $items;

    private Foo $first;

    private Foo $second;

    protected function setUp(): void
    {
        $this->first = new Foo();
        $this->first->setBar('first');
        $this->second = new Foo();
        $this->second->setBar('second');
        $this->items = new \ArrayObject([$this->first, $this->second]);
    }

    public function testRemovingWithDeleteFlagRequiresDeleteAccess(): void
    {
        $form = $this->createForm([]);

        $this->expectException(AccessDeniedException::class);
        $this->expectExceptionMessage('Access Denied to delete an element of the collection "items".');

        $form->submit(['items' => [
            0 => ['bar' => 'first'],
            1 => ['bar' => 'second', '_delete' => '1'],
        ]]);
    }

    public function testRemovingByOmissionRequiresDeleteAccess(): void
    {
        $form = $this->createForm([]);

        $this->expectException(AccessDeniedException::class);

        $form->submit(['items' => [
            0 => ['bar' => 'first'],
        ]]);
    }

    public function testRemovingTheWholeCollectionRequiresDeleteAccess(): void
    {
        $form = $this->createForm([]);

        $this->expectException(AccessDeniedException::class);

        $form->submit([]);
    }

    public function testDeleteAccessIsCheckedPerObject(): void
    {
        $form = $this->createForm(['delete' => fn (?object $object): bool => $object === $this->second]);

        $form->submit(['items' => [
            0 => ['bar' => 'first'],
            1 => ['bar' => 'second', '_delete' => '1'],
        ]]);

        static::assertSame([$this->first], array_values($this->items->getArrayCopy()));
    }

    public function testAddingRequiresCreateAccess(): void
    {
        $form = $this->createForm([]);

        $this->expectException(AccessDeniedException::class);
        $this->expectExceptionMessage('Access Denied to add an element to the collection "items".');

        $form->submit(['items' => [
            0 => ['bar' => 'first'],
            1 => ['bar' => 'second'],
            2 => ['bar' => 'new'],
        ]]);
    }

    public function testAddingWithCreateAccess(): void
    {
        $form = $this->createForm(['create' => static fn (): bool => true]);

        $form->submit(['items' => [
            0 => ['bar' => 'first'],
            1 => ['bar' => 'second'],
            2 => ['bar' => 'new'],
        ]]);

        static::assertCount(3, $this->items);
    }

    public function testNewRowsMarkedForDeletionDoNotRequireCreateAccess(): void
    {
        $form = $this->createForm([]);

        $form->submit(['items' => [
            0 => ['bar' => 'first'],
            1 => ['bar' => 'second'],
            2 => ['bar' => 'new', '_delete' => '1'],
        ]]);

        static::assertSame([$this->first, $this->second], array_values($this->items->getArrayCopy()));
    }

    public function testExistingRowsCanBeSubmittedWithoutAnyAccess(): void
    {
        $form = $this->createForm([]);

        $form->submit(['items' => [
            0 => ['bar' => 'first changed'],
            1 => ['bar' => 'second'],
        ]]);

        static::assertTrue($form->isSynchronized());
        static::assertSame('first changed', $this->first->getBar());
        static::assertCount(2, $this->items);
    }

    /**
     * @param array<string, callable(?object): bool> $access Granted actions, everything else is denied
     *
     * @return FormInterface<mixed>
     */
    private function createForm(array $access): FormInterface
    {
        $parentAdmin = static::createStub(AdminInterface::class);
        $parentAdmin->method('hasSubject')->willReturn(false);

        $parentFieldDescription = static::createStub(FieldDescriptionInterface::class);
        $parentFieldDescription->method('getAdmin')->willReturn($parentAdmin);

        $childAdmin = static::createStub(AdminInterface::class);
        $childAdmin->method('hasParentFieldDescription')->willReturn(true);
        $childAdmin->method('getParentFieldDescription')->willReturn($parentFieldDescription);
        $childAdmin->method('hasAccess')->willReturnCallback(
            static fn (string $action, ?object $object = null): bool => isset($access[$action]) && $access[$action]($object)
        );
        $childAdmin->method('getModelManager')->willReturn(static::createStub(ModelManagerInterface::class));
        $childAdmin->method('getClass')->willReturn(Foo::class);
        $childAdmin->method('getNewInstance')->willReturnCallback(static fn (): Foo => new Foo());
        $childAdmin->method('defineFormBuilder')->willReturnCallback(static function (FormBuilderInterface $builder): void {
            $builder->add('bar', TextType::class);
        });

        $fieldDescription = static::createStub(FieldDescriptionInterface::class);
        $fieldDescription->method('hasAssociationAdmin')->willReturn(true);
        $fieldDescription->method('getAssociationAdmin')->willReturn($childAdmin);
        $fieldDescription->method('getAdmin')->willReturn($parentAdmin);
        $fieldDescription->method('getName')->willReturn('items');
        $fieldDescription->method('getOption')->willReturnCallback(static fn (string $name, mixed $default = null): mixed => $default);

        $factory = Forms::createFormFactoryBuilder()
            ->addTypeExtension(new FormTypeFieldExtension([], []))
            ->addTypeExtension(new CollectionTypeExtension())
            ->getFormFactory();

        return $factory->createNamedBuilder('form', FormType::class, ['items' => $this->items])
            ->add('items', CollectionType::class, [
                'type' => AdminType::class,
                'modifiable' => true,
                'type_options' => [
                    'vivace_field_description' => $fieldDescription,
                    'data_class' => Foo::class,
                    'empty_data' => static fn (): Foo => new Foo(),
                ],
            ])
            ->getForm();
    }
}
