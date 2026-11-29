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

namespace Vivace\BlockBundle\Tests\Block;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Twig\Environment;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Block\BlockContextManager;
use Vivace\BlockBundle\Block\BlockLoaderInterface;
use Vivace\BlockBundle\Block\BlockServiceManagerInterface;
use Vivace\BlockBundle\Block\Service\AbstractBlockService;
use Vivace\BlockBundle\Block\Service\TextBlockService;
use Vivace\BlockBundle\Model\Block;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\BlockBundle\Tests\Fixtures\Block\__CG__\Vivace\BlockBundle\Model\Block as ProxyBlock;
use Vivace\BlockBundle\Tests\Fixtures\Block\CustomBlock;

final class BlockContextManagerTest extends TestCase
{
    /**
     * @phpstan-param class-string<Block> $settingsClass
     */
    #[DataProvider('provideClassSettingsCases')]
    public function testClassSettings(Block $block, string $settingsClass): void
    {
        $service = $this->createMock(AbstractBlockService::class);
        $service->expects(static::once())->method('configureSettings');

        $serviceManager = $this->createMock(BlockServiceManagerInterface::class);
        $serviceManager->expects(static::once())->method('get')->with($block)->willReturn($service);

        $manager = new BlockContextManager(static::createStub(BlockLoaderInterface::class), $serviceManager);
        $manager->addSettingsByClass(Block::class, ['template' => 'base.html.twig']);
        $manager->addSettingsByClass($settingsClass, ['template' => 'class.html.twig'], true);

        static::assertSame('class.html.twig', $manager->get($block)->getSetting('template'));
    }

    /**
     * @phpstan-return iterable<string, array{Block, class-string<Block>}>
     */
    public static function provideClassSettingsCases(): iterable
    {
        yield 'ordinary block' => [new Block(), Block::class];
        yield 'subclass keeps its own settings' => [new CustomBlock(), CustomBlock::class];
        yield 'Doctrine proxy uses original class settings' => [new ProxyBlock(), Block::class];
    }

    public function testGetWithValidData(): void
    {
        $service = $this->createMock(AbstractBlockService::class);

        $service->expects(static::once())->method('configureSettings');

        $blockLoader = static::createStub(BlockLoaderInterface::class);

        $serviceManager = $this->createMock(BlockServiceManagerInterface::class);
        $serviceManager->expects(static::once())->method('get')->willReturn($service);

        $block = $this->createMock(BlockInterface::class);
        $block->expects(static::once())->method('getSettings')->willReturn([]);

        $manager = new BlockContextManager($blockLoader, $serviceManager);

        $settings = ['template' => 'custom.html.twig'];

        $blockContext = $manager->get($block, $settings);

        static::assertInstanceOf(BlockContextInterface::class, $blockContext);

        static::assertSame([
            'attr' => [],
            'template' => 'custom.html.twig',
        ], $blockContext->getSettings());
    }

    public function testGetWithBlockMeta(): void
    {
        $service = $this->createMock(AbstractBlockService::class);

        $service->expects(static::once())->method('configureSettings');

        $blockLoader = $this->createMock(BlockLoaderInterface::class);
        $blockLoader->expects(static::once())->method('load')->willReturn($block = new Block());

        $serviceManager = $this->createMock(BlockServiceManagerInterface::class);
        $serviceManager->expects(static::once())->method('get')->willReturn($service);

        $blockMeta = [
            'type' => 'some_block_id',
        ];

        $manager = new BlockContextManager($blockLoader, $serviceManager);

        $settings = ['template' => 'custom.html.twig'];

        $blockContext = $manager->get($blockMeta, $settings);

        static::assertInstanceOf(BlockContextInterface::class, $blockContext);

        static::assertSame([
            'template' => 'custom.html.twig',
        ], $block->getSettings());

        static::assertSame([
            'attr' => [],
            'template' => 'custom.html.twig',
        ], $blockContext->getSettings());
    }

    public function testGetWithSettings(): void
    {
        $service = $this->createMock(AbstractBlockService::class);
        $service->expects(static::once())->method('configureSettings');

        $blockLoader = static::createStub(BlockLoaderInterface::class);

        $serviceManager = $this->createMock(BlockServiceManagerInterface::class);
        $serviceManager->expects(static::once())->method('get')->willReturn($service);

        $block = $this->createMock(BlockInterface::class);
        $block->expects(static::once())->method('getSettings')->willReturn([]);

        $manager = new BlockContextManager($blockLoader, $serviceManager);

        $settings = ['template' => 'custom.html.twig'];

        $blockContext = $manager->get($block, $settings);

        static::assertInstanceOf(BlockContextInterface::class, $blockContext);

        static::assertSame([
            'attr' => [],
            'template' => 'custom.html.twig',
        ], $blockContext->getSettings());
    }

    public function testWithInvalidSettings(): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects(static::once())->method('error');

        $service = $this->createMock(AbstractBlockService::class);
        $service->expects(static::exactly(2))->method('configureSettings');

        $blockLoader = static::createStub(BlockLoaderInterface::class);

        $serviceManager = $this->createMock(BlockServiceManagerInterface::class);
        $serviceManager->expects(static::exactly(2))->method('get')->willReturn($service);

        $block = $this->createMock(BlockInterface::class);
        $block->expects(static::once())->method('getSettings')->willReturn([
            'template' => 'custom.html.twig',
            'attr' => 'shouldBeAnArray',
        ]);
        $block->expects(static::once())->method('getSetting')->with('template')->willReturn('custom.html.twig');

        $manager = new BlockContextManager($blockLoader, $serviceManager, $logger);

        $blockContext = $manager->get($block);

        static::assertInstanceOf(BlockContextInterface::class, $blockContext);
    }

    public function testConfiguredSettingsOverrideDefaultsOfTheBlockService(): void
    {
        $manager = $this->createManagerForTextBlock();
        $manager->addSettingsByType('vivace.block.service.text', ['content' => 'Configured by type'], true);

        static::assertSame('Configured by type', $manager->get($this->createTextBlock())->getSetting('content'));
    }

    public function testConfiguredClassSettingsOverrideDefaultsOfTheBlockService(): void
    {
        $manager = $this->createManagerForTextBlock();
        $manager->addSettingsByClass(Block::class, ['template' => 'configured.html.twig'], true);

        static::assertSame('configured.html.twig', $manager->get($this->createTextBlock())->getSetting('template'));
    }

    public function testStoredSettingsOverrideConfiguredSettings(): void
    {
        $manager = $this->createManagerForTextBlock();
        $manager->addSettingsByType('vivace.block.service.text', ['content' => 'Configured by type'], true);

        $block = $this->createTextBlock();
        $block->setSettings(['content' => 'Stored content']);

        static::assertSame('Stored content', $manager->get($block)->getSetting('content'));
    }

    private function createManagerForTextBlock(): BlockContextManager
    {
        $blockServiceManager = static::createStub(BlockServiceManagerInterface::class);
        $blockServiceManager->method('get')->willReturn(new TextBlockService(static::createStub(Environment::class)));

        return new BlockContextManager(static::createStub(BlockLoaderInterface::class), $blockServiceManager);
    }

    private function createTextBlock(): Block
    {
        $block = new Block();
        $block->setId(1);
        $block->setType('vivace.block.service.text');

        return $block;
    }
}
