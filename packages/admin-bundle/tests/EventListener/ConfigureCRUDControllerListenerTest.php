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

namespace Vivace\AdminBundle\Tests\EventListener;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Twig\Environment;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Controller\CRUDController;
use Vivace\AdminBundle\EventListener\ConfigureCRUDControllerListener;
use Vivace\AdminBundle\Request\AdminFetcherInterface;

final class ConfigureCRUDControllerListenerTest extends TestCase
{
    private ConfigureCRUDControllerListener $listener;

    protected function setUp(): void
    {
        $this->listener = new ConfigureCRUDControllerListener();
    }

    public function testItConfiguresCRUDController(): void
    {
        $container = new Container();

        $admin = static::createStub(AdminInterface::class);
        $admin
            ->method('hasTemplateRegistry')
            ->willReturn(true);

        $adminFetcher = $this->createMock(AdminFetcherInterface::class);
        $container->set('vivace.admin.request.fetcher', $adminFetcher);

        $request = new Request([], [], [
            '_vivace_admin' => 'admin.code',
        ]);

        $controller = new CRUDController();
        $controller->setContainer($container);

        $controllerEvent = new ControllerEvent(
            static::createStub(HttpKernelInterface::class),
            $controller->listAction(...),
            $request,
            HttpKernelInterface::MAIN_REQUEST
        );

        $adminFetcher
            ->expects(static::once())
            ->method('get')
            ->with($request)
            ->willReturn($admin);

        $twig = $this->createMock(Environment::class);
        $container->set('twig', $twig);

        $callNumber = 0;
        $twig
            ->expects(static::exactly(2))
            ->method('addGlobal')
            ->willReturnCallback(static function (string $name) use (&$callNumber) {
                ++$callNumber;
                match ($callNumber) {
                    1 => static::assertSame('admin', $name),
                    2 => static::assertSame('base_template', $name),
                    default => throw new \LogicException('Exactly 2 calls'),
                };
            });

        $this->listener->onKernelController($controllerEvent);
    }
}
