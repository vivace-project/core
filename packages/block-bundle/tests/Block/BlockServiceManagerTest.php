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

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Vivace\BlockBundle\Block\BlockServiceManager;
use Vivace\BlockBundle\Block\Service\BlockServiceInterface;
use Vivace\BlockBundle\Exception\BlockServiceNotFoundException;
use Vivace\BlockBundle\Model\BlockInterface;

final class BlockServiceManagerTest extends TestCase
{
    public function testGetBlockService(): void
    {
        $service = static::createStub(BlockServiceInterface::class);

        $container = new Container();
        $container->set('test', $service);

        $manager = new BlockServiceManager($container, []);
        $manager->add('test', 'test');

        $block = static::createStub(BlockInterface::class);
        $block->method('getType')->willReturn('test');

        static::assertSame($service, $manager->get($block));
    }

    public function testInvalidServiceType(): void
    {
        $this->expectException(BlockServiceNotFoundException::class);

        $service = static::createStub(\stdClass::class);

        $container = new Container();
        $container->set('test', $service);

        $manager = new BlockServiceManager($container, []);

        $manager->add('test', 'test');

        $block = static::createStub(BlockInterface::class);
        $block->method('getType')->willReturn('test');

        $manager->get($block);
    }

    public function testGetBlockServiceException(): void
    {
        $this->expectException(BlockServiceNotFoundException::class);

        $manager = new BlockServiceManager(new Container(), []);

        $block = static::createStub(BlockInterface::class);
        $block->method('getType')->willReturn('fakse');

        $manager->get($block);
    }

    public function testGetEmptyListFromInvalidContext(): void
    {
        $manager = new BlockServiceManager(new Container(), []);

        $service = static::createStub(BlockServiceInterface::class);

        $manager->add('foo.bar', $service);

        static::assertSame([], $manager->getServicesByContext('fake'));
    }

    public function testGetListFromValidContext(): void
    {
        $manager = new BlockServiceManager(new Container(), []);

        $service = static::createStub(BlockServiceInterface::class);

        $manager->add('foo.bar', $service, ['fake']);

        static::assertSame(['foo.bar' => $service], $manager->getServicesByContext('fake'));
    }

    public function testGetServicesByContextWithoutContainers(): void
    {
        $service = static::createStub(BlockServiceInterface::class);

        $container = new Container();
        $container->set('test', $service);

        $manager = new BlockServiceManager($container, ['foo']);

        $service = static::createStub(BlockServiceInterface::class);

        $manager->add('foo.bar', $service, ['bar']);

        static::assertSame([], $manager->getServicesByContext('fake', false));
    }
}
