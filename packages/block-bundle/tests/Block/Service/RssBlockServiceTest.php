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

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vivace\BlockBundle\Block\BlockContext;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Block\Service\RssBlockService;
use Vivace\BlockBundle\Form\Mapper\FormMapper;
use Vivace\BlockBundle\Model\Block;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\BlockBundle\Test\BlockServiceTestCase;

#[AllowMockObjectsWithoutExpectations]
final class RssBlockServiceTest extends BlockServiceTestCase
{
    /**
     * only test if the API is not broken.
     */
    public function testService(): void
    {
        $service = new RssBlockService($this->twig);

        $block = new Block();
        $block->setType('core.text');
        $block->setSettings([
            'content' => 'my text',
        ]);

        $optionResolver = new OptionsResolver();
        $service->configureSettings($optionResolver);

        $blockContext = new BlockContext($block, $optionResolver->resolve());

        $formMapper = $this->createMock(FormMapper::class);
        $formMapper->expects(static::exactly(2))->method('add');

        $service->configureCreateForm($formMapper, $block);
        $service->configureEditForm($formMapper, $block);

        $service->execute($blockContext);
    }

    public function testExecute(): void
    {
        $block = static::createStub(BlockInterface::class);

        $blockContext = static::createStub(BlockContextInterface::class);
        $blockContext->method('getTemplate')
            ->willReturn('@VivaceBlock/Block/block_core_rss.html.twig');
        $blockContext->method('getSettings')
            ->willReturn([
                'title' => 'foo',
                'url' => 'http://example.com',
            ]);
        $blockContext->method('getBlock')
            ->willReturn($block);

        $this->twig->expects(static::once())->method('render')
            ->with('@VivaceBlock/Block/block_core_rss.html.twig', [
                'feeds' => false,
                'block' => $block,
                'settings' => [
                    'title' => 'foo',
                    'url' => 'http://example.com',
                ],
            ]);

        $service = new RssBlockService($this->twig);
        $response = $service->execute($blockContext);

        static::assertInstanceOf(Response::class, $response);
    }
}
