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

namespace Vivace\AdminBundle\Tests\Form\Extension\Field\Type;

use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Form;
use Symfony\Component\Form\FormConfigBuilder;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\Form\ResolvedFormType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
use Vivace\AdminBundle\Form\Extension\Field\Type\FormTypeFieldExtension;

final class FormTypeFieldExtensionTest extends TestCase
{
    public function testExtendedType(): void
    {
        static::assertSame([FormType::class], FormTypeFieldExtension::getExtendedTypes());
    }

    public function testDefaultOptions(): void
    {
        $extension = new FormTypeFieldExtension([], []);

        $resolver = new OptionsResolver();
        $extension->configureOptions($resolver);

        $options = $resolver->resolve();

        static::assertArrayHasKey('vivace_admin', $options);
        static::assertArrayHasKey('vivace_field_description', $options);

        static::assertNull($options['vivace_admin']);
        static::assertNull($options['vivace_field_description']);
    }

    public function testBuildViewWithNoVivaceAdminArray(): void
    {
        $eventDispatcher = static::createStub(EventDispatcherInterface::class);

        $parentFormView = new FormView();
        $parentFormView->vars['vivace_admin_enabled'] = false;

        $formView = new FormView();
        $formView->parent = $parentFormView;

        $options = [];
        $config = new FormConfigBuilder('test', \stdClass::class, $eventDispatcher, $options);
        $form = new Form($config);

        $extension = new FormTypeFieldExtension([], []);
        $extension->buildView($formView, $form, []);

        static::assertArrayHasKey('vivace_admin', $formView->vars);
        static::assertNull($formView->vars['vivace_admin']);
    }

    public function testBuildFormWithFieldDescription(): void
    {
        $admin = static::createStub(AdminInterface::class);

        $fieldDescription = static::createStub(FieldDescriptionInterface::class);
        $fieldDescription
            ->method('getAdmin')
            ->willReturn($admin);
        $fieldDescription
            ->method('getName')
            ->willReturn('name');
        $fieldDescription
            ->method('getOption')
            ->willReturnCallback(static fn (string $option, mixed $default = null): mixed => $default);

        $resolvedFormType = new ResolvedFormType(static::createStub(FormTypeInterface::class));
        $formBuilder = $resolvedFormType->createBuilder(
            static::createStub(FormFactoryInterface::class),
            'test'
        );

        $extension = new FormTypeFieldExtension([], []);
        $extension->buildForm($formBuilder, [
            'vivace_field_description' => $fieldDescription,
        ]);

        static::assertTrue($formBuilder->getAttribute('vivace_admin_enabled'));
        static::assertSame([
            'name' => 'name',
            'admin' => $admin,
            'value' => null,
            'edit' => 'standard',
            'inline' => 'natural',
            'field_description' => $fieldDescription,
            'block_name' => false,
            'options' => [],
            'class' => '',
        ], $formBuilder->getAttribute('vivace_admin'));
    }

    public function testBuildViewWithWithVivaceAdmin(): void
    {
        $admin = $this->createMock(AdminInterface::class);
        $admin->expects(static::exactly(2))->method('getCode')->willReturn('my.admin.reference');

        $eventDispatcher = static::createStub(EventDispatcherInterface::class);

        $formView = new FormView();
        $options = [];
        $config = new FormConfigBuilder('test', \stdClass::class, $eventDispatcher, $options);
        $config->setAttribute('vivace_admin', [
            'admin' => $admin,
            'name' => 'name',
        ]);
        $config->setAttribute('vivace_admin_enabled', true);

        $form = new Form($config);

        $formView->parent = new FormView();
        $formView->parent->vars['vivace_admin_enabled'] = false;

        $formView->vars['block_prefixes'] = ['form', 'field', 'text', '_s50b26aa76cb96_username'];

        $extension = new FormTypeFieldExtension([], []);
        $extension->buildView($formView, $form, []);

        static::assertArrayHasKey('block_prefixes', $formView->vars);
        static::assertArrayHasKey('vivace_admin_enabled', $formView->vars);
        static::assertArrayHasKey('vivace_admin', $formView->vars);

        $expected = [
            'form',
            'field',
            'text',
            '_s50b26aa76cb96_username',
            'my_admin_reference_text',
            'my_admin_reference_name_text',
            'my_admin_reference_name_text_username',
        ];

        static::assertSame($expected, $formView->vars['block_prefixes']);
        static::assertTrue($formView->vars['vivace_admin_enabled']);
    }

    public function testBuildViewWithNestedForm(): void
    {
        $eventDispatcher = static::createStub(EventDispatcherInterface::class);

        $formView = new FormView();
        $formView->vars['name'] = 'format';

        $options = [];
        $config = new FormConfigBuilder('test', \stdClass::class, $eventDispatcher, $options);
        $config->setAttribute('vivace_admin', ['admin' => false]);

        $form = new Form($config);

        $formView->parent = new FormView();
        $formView->parent->vars['vivace_admin_enabled'] = true;
        $formView->parent->vars['vivace_admin_code'] = 'parent_code';
        $formView->parent->vars['name'] = 'settings';

        $formView->vars['block_prefixes'] = ['form', 'field', 'text', '_s50b26aa76cb96_settings_format'];

        $extension = new FormTypeFieldExtension([], []);
        $extension->buildView($formView, $form, []);

        static::assertArrayHasKey('block_prefixes', $formView->vars);
        static::assertArrayHasKey('vivace_admin_enabled', $formView->vars);
        static::assertArrayHasKey('vivace_admin', $formView->vars);

        $expected = [
            'value' => null,
            'attr' => [],
            'name' => 'format',
            'block_prefixes' => [
                'form',
                'field',
                'text',
                '_s50b26aa76cb96_settings_format',
                'parent_code_text',
                'parent_code_text_settings_format',
                'parent_code_text_settings_settings_format',
            ],
            'vivace_admin_enabled' => true,
            'vivace_admin' => [
                'admin' => false,
                'field_description' => false,
                'name' => false,
                'edit' => 'standard',
                'inline' => 'natural',
                'block_name' => false,
                'class' => false,
                'options' => [],
            ],
            'vivace_admin_code' => 'parent_code',
        ];

        static::assertSame($expected, $formView->vars);
    }

    public function testBuildViewWithNestedFormWithNoParent(): void
    {
        $eventDispatcher = static::createStub(EventDispatcherInterface::class);

        $formView = new FormView();
        $options = [];
        $config = new FormConfigBuilder('test', \stdClass::class, $eventDispatcher, $options);
        $form = new Form($config);

        $extension = new FormTypeFieldExtension([], []);
        $extension->buildView($formView, $form, []);

        static::assertArrayNotHasKey('block_prefixes', $formView->vars);
        static::assertArrayHasKey('vivace_admin_enabled', $formView->vars);
        static::assertArrayHasKey('vivace_admin', $formView->vars);
    }

    public function testBuildViewCollectionField(): void
    {
        $eventDispatcher = static::createStub(EventDispatcherInterface::class);

        $formView = new FormView();
        $formView->vars['name'] = 'field';
        $formView->vars['attr'] = ['hidden' => true];
        $formView->vars['block_prefixes'] = [
            'form',
            'field',
            'checkbox',
            '_parent_collection_entry_field',
        ];
        $formView->vars['unique_block_prefix'] = '_parent_collection_entry_field';
        $formView->vars['vivace_admin_enabled'] = true;
        $formView->vars['vivace_admin_code'] = 'admin.parent';

        $formView->parent = new FormView();
        $formView->parent->vars['name'] = '0';
        $formView->parent->vars['block_prefixes'] = [
            'form',
            'parent_specification',
            '_parent_collection_entry',
            'admin_parent_parent_field',
            'admin_parent_parent_field_collection_0',
            'admin_parent_parent_field_collection__parent_collection_entry',
        ];
        $formView->parent->vars['unique_block_prefix'] = '_parent_collection_entry';
        $formView->parent->vars['vivace_admin_enabled'] = true;
        $formView->parent->vars['vivace_admin_code'] = 'admin.parent';

        $formView->parent->parent = new FormView();
        $formView->parent->parent->vars['name'] = 'collection';
        $formView->parent->parent->vars['block_prefixes'] = [
            'form',
            'collection',
            'vivace_type_native_collection',
            '_parent_collection',
            'admin_parent_vivace_type_native_collection',
            'admin_parent_collection_vivace_type_native_collection',
            'admin_parent_collection_vivace_type_native_collection__parent_collection',
            'field_collection',
        ];
        $formView->parent->parent->vars['unique_block_prefix'] = '_parent_collection';
        $formView->parent->parent->vars['vivace_admin_enabled'] = false;
        $formView->parent->parent->vars['vivace_admin_code'] = 'admin.parent';

        $formView->parent->parent->parent = new FormView();
        $formView->parent->parent->parent->vars['name'] = 'parent';
        $formView->parent->parent->parent->vars['block_prefixes'] = [
            'form',
            '_parent',
        ];
        $formView->parent->parent->parent->vars['unique_block_prefix'] = '_parent';
        $formView->parent->parent->parent->vars['vivace_admin_enabled'] = false;

        $options = [];
        $config = new FormConfigBuilder('test', \stdClass::class, $eventDispatcher, $options);
        $config->setAttribute('vivace_admin', ['admin' => false]);

        $form = new Form($config);

        $extension = new FormTypeFieldExtension([], []);
        $extension->buildView($formView, $form, []);

        $expected = [
            'form',
            'field',
            'checkbox',
            '_parent_collection_entry_field',
            'admin_parent_checkbox',
            'admin_parent_checkbox_0_field',
            'admin_parent_checkbox_0__parent_collection_entry_field',
        ];

        static::assertSame($expected, $formView->vars['block_prefixes']);
    }
}
