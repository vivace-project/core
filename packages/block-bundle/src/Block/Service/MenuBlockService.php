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

namespace Vivace\BlockBundle\Block\Service;

use Knp\Menu\ItemInterface;
use Knp\Menu\Provider\MenuProviderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Twig\Environment;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Menu\MenuRegistryInterface;
use Vivace\BlockBundle\Meta\Metadata;
use Vivace\BlockBundle\Meta\MetadataInterface;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\Form\Validator\ErrorElement;

/**
 * @author Hugo Briand <briand@ekino.com>
 */
final class MenuBlockService extends AbstractMenuBlockService
{
    public function __construct(
        Environment $twig,
        private MenuProviderInterface $menuProvider,
        private MenuRegistryInterface $menuRegistry,
    ) {
        parent::__construct($twig);
    }

    public function validate(ErrorElement $errorElement, BlockInterface $block): void
    {
        $name = $block->getSetting('menu_name');
        if (null !== $name && '' !== $name && !$this->menuProvider->has($name)) {
            // If we specified a menu_name, check that it exists
            $errorElement->with('menu_name')
                ->addViolation('vivace.block.menu.not_existing', ['%name%' => $name])
            ->end();
        }
    }

    public function configureSettings(OptionsResolver $resolver): void
    {
        parent::configureSettings($resolver);

        $resolver->setDefaults([
            'menu_name' => '',
        ]);
    }

    public function getMetadata(): MetadataInterface
    {
        return new Metadata('vivace.block.service.menu', null, null, 'VivaceBlockBundle', [
            'class' => 'fa fa-bars',
        ]);
    }

    protected function getFormSettingsKeys(): array
    {
        $choiceOptions = [
            'required' => true,
            'label' => 'form.label_menu_name',
            'translation_domain' => 'VivaceBlockBundle',
        ];

        $choiceOptions['choices'] = array_flip($this->menuRegistry->getAliasNames());

        return array_merge(
            parent::getFormSettingsKeys(),
            [
                ['menu_name', ChoiceType::class, $choiceOptions],
            ]
        );
    }

    protected function getMenu(BlockContextInterface $blockContext): ItemInterface|string
    {
        $settings = $blockContext->getSettings();

        return $settings['menu_name'];
    }
}
