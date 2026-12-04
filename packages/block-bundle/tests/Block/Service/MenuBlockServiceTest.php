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

namespace Vivace\BlockBundle\Tests\Block\Service;

use Knp\Menu\Provider\MenuProviderInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Vivace\BlockBundle\Block\Service\MenuBlockService;
use Vivace\BlockBundle\Form\Mapper\FormMapper;
use Vivace\BlockBundle\Menu\MenuRegistryInterface;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\BlockBundle\Test\BlockServiceTestCase;
use Vivace\Form\Type\ImmutableArrayType;

#[AllowMockObjectsWithoutExpectations]
final class MenuBlockServiceTest extends BlockServiceTestCase
{
    /**
     * @var MenuRegistryInterface&MockObject
     */
    private MenuRegistryInterface $menuRegistry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->menuRegistry = $this->createMock(MenuRegistryInterface::class);
    }

    #[Group('legacy')]
    public function testBuildEditForm(): void
    {
        $this->menuRegistry->expects(static::once())->method('getAliasNames')
            ->willReturn([
                'acme:demobundle:menu' => 'Test Menu',
            ]);

        $formMapper = $this->createMock(FormMapper::class);
        $block = static::createStub(BlockInterface::class);

        $choiceOptions = [
            'required' => true,
            'label' => 'form.label_menu_name',
            'translation_domain' => 'VivaceBlockBundle',
        ];

        $choiceOptions['choices'] = [
            'Test Menu' => 'acme:demobundle:menu',
        ];

        $formMapper->expects(static::once())->method('add')
            ->with('settings', ImmutableArrayType::class, [
                'keys' => [
                    ['title', TextType::class, [
                        'required' => false,
                        'label' => 'form.label_title',
                        'translation_domain' => 'VivaceBlockBundle',
                    ]],
                    ['safe_labels', CheckboxType::class, [
                        'required' => false,
                        'label' => 'form.label_safe_labels',
                        'translation_domain' => 'VivaceBlockBundle',
                    ]],
                    ['current_class', TextType::class, [
                        'required' => false,
                        'label' => 'form.label_current_class',
                        'translation_domain' => 'VivaceBlockBundle',
                    ]],
                    ['first_class', TextType::class, [
                        'required' => false,
                        'label' => 'form.label_first_class',
                        'translation_domain' => 'VivaceBlockBundle',
                    ]],
                    ['last_class', TextType::class, [
                        'required' => false,
                        'label' => 'form.label_last_class',
                        'translation_domain' => 'VivaceBlockBundle',
                    ]],
                    ['menu_template', TextType::class, [
                        'required' => false,
                        'label' => 'form.label_menu_template',
                        'translation_domain' => 'VivaceBlockBundle',
                    ]],
                    ['menu_name', ChoiceType::class, $choiceOptions],
                ],
                'translation_domain' => 'VivaceBlockBundle',
            ]);

        $blockService = new MenuBlockService($this->twig, static::createStub(MenuProviderInterface::class), $this->menuRegistry);
        $blockService->configureEditForm($formMapper, $block);
    }

    public function testDefaultSettings(): void
    {
        $blockService = new MenuBlockService($this->twig, static::createStub(MenuProviderInterface::class), $this->menuRegistry);
        $blockContext = $this->getBlockContext($blockService);

        $this->assertSettings([
            'title' => '',
            'template' => '@VivaceBlock/Block/block_core_menu.html.twig',
            'menu_name' => '',
            'safe_labels' => false,
            'current_class' => 'active',
            'first_class' => false,
            'last_class' => false,
            'menu_template' => null,
        ], $blockContext);
    }
}
