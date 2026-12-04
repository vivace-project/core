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

namespace Vivace\AdminBundle\Tests\Twig\Extension;

use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\Exception\AdminCodeNotFoundException;
use Vivace\AdminBundle\Templating\MutableTemplateRegistryInterface;
use Vivace\AdminBundle\Templating\TemplateRegistryInterface;
use Vivace\AdminBundle\Twig\Extension\TemplateRegistryExtension;
use Vivace\AdminBundle\Twig\TemplateRegistryRuntime;

/**
 * NEXT_MAJOR: Remove this test.
 */
#[IgnoreDeprecations]
final class TemplateRegistryExtensionTest extends TestCase
{
    private TemplateRegistryExtension $extension;

    protected function setUp(): void
    {
        $templateRegistry = $this->createMock(TemplateRegistryInterface::class);
        $templateRegistry->method('getTemplate')->with('edit')->willReturn('@VivaceAdmin/CRUD/edit.html.twig');

        $adminTemplateRegistry = $this->createMock(MutableTemplateRegistryInterface::class);
        $adminTemplateRegistry->method('getTemplate')->with('edit')->willReturn('@VivaceAdmin/CRUD/edit.html.twig');

        $admin = static::createStub(AdminInterface::class);
        $admin
            ->method('getTemplateRegistry')
            ->willReturn($adminTemplateRegistry);

        $container = new Container();
        $container->set('admin.post', $admin);
        $pool = new Pool($container, ['admin.post']);

        $this->extension = new TemplateRegistryExtension(new TemplateRegistryRuntime(
            $templateRegistry,
            $pool
        ));
    }

    public function testGetFunctions(): void
    {
        static::assertCount(2, $this->extension->getFunctions());
    }

    public function testGetAdminTemplate(): void
    {
        static::assertSame(
            '@VivaceAdmin/CRUD/edit.html.twig',
            $this->extension->getAdminTemplate('edit', 'admin.post')
        );
    }

    public function testGetAdminTemplateFailure(): void
    {
        $this->expectException(AdminCodeNotFoundException::class);

        $this->expectExceptionMessage('Admin service "admin.non-existing" not found in admin pool. Did you mean "admin.post" or one of those: []?');

        static::assertSame(
            '@VivaceAdmin/CRUD/edit.html.twig',
            $this->extension->getAdminTemplate('edit', 'admin.non-existing')
        );
    }

    public function testGetGlobalTemplate(): void
    {
        static::assertSame(
            '@VivaceAdmin/CRUD/edit.html.twig',
            $this->extension->getGlobalTemplate('edit')
        );
    }
}
