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

namespace Vivace\AdminBundle\Tests\Security\Handler;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Security\Handler\NoopSecurityHandler;

final class NoopSecurityHandlerTest extends TestCase
{
    private NoopSecurityHandler $handler;

    protected function setUp(): void
    {
        $this->handler = new NoopSecurityHandler();
    }

    public function testIsGranted(): void
    {
        static::assertTrue($this->handler->isGranted($this->getVivaceAdminObject(), ['TOTO']));
        static::assertTrue($this->handler->isGranted($this->getVivaceAdminObject(), 'TOTO'));
    }

    public function testBuildSecurityInformation(): void
    {
        static::assertSame([], $this->handler->buildSecurityInformation($this->getVivaceAdminObject()));
    }

    #[DoesNotPerformAssertions]
    public function testCreateObjectSecurity(): void
    {
        $this->handler->createObjectSecurity($this->getVivaceAdminObject(), new \stdClass());
    }

    #[DoesNotPerformAssertions]
    public function testDeleteObjectSecurity(): void
    {
        $this->handler->deleteObjectSecurity($this->getVivaceAdminObject(), new \stdClass());
    }

    public function testGetBaseRole(): void
    {
        static::assertSame('', $this->handler->getBaseRole($this->getVivaceAdminObject()));
    }

    /**
     * @return AdminInterface<object>&MockObject
     */
    private function getVivaceAdminObject(): AdminInterface
    {
        return $this->createMock(AdminInterface::class);
    }
}
