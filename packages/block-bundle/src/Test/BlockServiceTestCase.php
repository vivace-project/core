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

namespace Vivace\BlockBundle\Test;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Block\BlockContextManager;
use Vivace\BlockBundle\Block\BlockContextManagerInterface;
use Vivace\BlockBundle\Block\BlockLoaderInterface;
use Vivace\BlockBundle\Block\BlockServiceManagerInterface;
use Vivace\BlockBundle\Block\Service\BlockServiceInterface;
use Vivace\BlockBundle\Model\BlockInterface;

/**
 * Abstract test class for block service tests.
 *
 * @author Sullivan Senechal <soullivaneuh@gmail.com>
 */
abstract class BlockServiceTestCase extends TestCase
{
    /**
     * @var MockObject&BlockServiceManagerInterface
     */
    protected $blockServiceManager;

    /**
     * @var BlockContextManagerInterface
     */
    protected $blockContextManager;

    /**
     * @var MockObject&Environment
     */
    protected $twig;

    /**
     * @var MockObject&BlockInterface
     */
    protected $block;

    protected function setUp(): void
    {
        $this->blockServiceManager = $this->createMock(BlockServiceManagerInterface::class);
        $this->blockContextManager = new BlockContextManager(static::createStub(BlockLoaderInterface::class), $this->blockServiceManager);
        $this->twig = $this->createMock(Environment::class);
        $this->block = $this->createMock(BlockInterface::class);
    }

    /**
     * Create a mocked block service.
     */
    protected function getBlockContext(BlockServiceInterface $blockService): BlockContextInterface
    {
        $this->blockServiceManager->expects(static::once())->method('get')->willReturn($blockService);
        $this->block->expects(static::once())->method('getSettings')->willReturn([]);

        return $this->blockContextManager->get($this->block);
    }

    /**
     * Asserts that the block settings have the expected values.
     *
     * @param array<string, mixed> $expected Expected settings
     */
    protected function assertSettings(array $expected, BlockContextInterface $blockContext): void
    {
        $completeExpectedOptions = $expected + [
            'attr' => [],
        ];

        ksort($completeExpectedOptions);
        $blockSettings = $blockContext->getSettings();
        ksort($blockSettings);

        static::assertSame($completeExpectedOptions, $blockSettings);
    }
}
