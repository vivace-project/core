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

namespace Vivace\AdminBundle\Tests\Command;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\DependencyInjection\Container;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\Command\ListAdminCommand;

/**
 * @author Andrej Hudec <pulzarraider@gmail.com>
 */
final class ListAdminCommandTest extends TestCase
{
    public function testExecute(): void
    {
        $application = new Application();

        $container = new Container();

        $admin1 = $this->createMock(AdminInterface::class);
        $admin1
            ->method('getClass')
            ->willReturn('Acme\Entity\Foo');

        $admin2 = $this->createMock(AdminInterface::class);
        $admin2
            ->method('getClass')
            ->willReturn('Acme\Entity\Bar');

        $container->set('acme.admin.foo', $admin1);
        $container->set('acme.admin.bar', $admin2);

        $pool = new Pool($container, ['acme.admin.foo', 'acme.admin.bar']);
        $command = new ListAdminCommand($pool);

        CommandHelper::addCommandToApplication($application, $command);

        $command = $application->find('vivace:admin:list');
        $commandTester = new CommandTester($command);
        $commandTester->execute(['command' => $command->getName()]);

        static::assertMatchesRegularExpression('@Admin services:\s+acme.admin.foo\s+Acme\\\Entity\\\Foo\s+acme.admin.bar\s+Acme\\\Entity\\\Bar@', $commandTester->getDisplay());
    }
}
