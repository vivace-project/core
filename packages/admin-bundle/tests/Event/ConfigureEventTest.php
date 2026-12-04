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

namespace Vivace\AdminBundle\Tests\Event;

use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Event\ConfigureEvent;
use Vivace\AdminBundle\Mapper\MapperInterface;

final class ConfigureEventTest extends TestCase
{
    /**
     * @var ConfigureEvent<object>
     */
    private ConfigureEvent $event;

    /**
     * @var AdminInterface<object>&Stub
     */
    private AdminInterface $admin;

    /**
     * @var MapperInterface<object>&Stub
     */
    private MapperInterface $mapper;

    protected function setUp(): void
    {
        $this->admin = static::createStub(AdminInterface::class);
        $this->mapper = static::createStub(MapperInterface::class);

        $this->event = new ConfigureEvent($this->admin, $this->mapper, 'Foo');
    }

    public function testGetType(): void
    {
        static::assertSame('Foo', $this->event->getType());
    }

    public function testGetAdmin(): void
    {
        $result = $this->event->getAdmin();

        static::assertInstanceOf(AdminInterface::class, $result);
        static::assertSame($this->admin, $result);
    }

    public function testGetMapper(): void
    {
        $result = $this->event->getMapper();

        static::assertInstanceOf(MapperInterface::class, $result);
        static::assertSame($this->mapper, $result);
    }
}
