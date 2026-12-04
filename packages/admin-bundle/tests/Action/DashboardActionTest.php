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

namespace Vivace\AdminBundle\Tests\Action;

use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
use Vivace\AdminBundle\Action\DashboardAction;
use Vivace\AdminBundle\Templating\MutableTemplateRegistryInterface;

final class DashboardActionTest extends TestCase
{
    /**
     * @var MutableTemplateRegistryInterface&Stub
     */
    private MutableTemplateRegistryInterface $templateRegistry;

    private DashboardAction $action;

    protected function setUp(): void
    {
        $this->templateRegistry = static::createStub(MutableTemplateRegistryInterface::class);

        $this->action = new DashboardAction(
            [],
            $this->templateRegistry,
            static::createStub(Environment::class)
        );
    }

    public function testdashboardActionStandardRequest(): void
    {
        $request = new Request();

        $this->templateRegistry->method('getTemplate')->willReturnMap([
            ['layout', 'layout.html'],
            ['dashboard', 'dashboard.html'],
        ]);

        static::assertInstanceOf(Response::class, ($this->action)($request));
    }

    public function testDashboardActionAjaxLayout(): void
    {
        $request = new Request();
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        $this->templateRegistry->method('getTemplate')->willReturnMap([
            ['ajax', 'ajax.html'],
            ['dashboard', 'dashboard.html'],
        ]);

        static::assertInstanceOf(Response::class, ($this->action)($request));
    }
}
