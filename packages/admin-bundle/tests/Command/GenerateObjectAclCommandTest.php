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
use Symfony\Component\Console\Output\StreamOutput;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\Security\Acl\Domain\UserSecurityIdentity;
use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\Command\GenerateObjectAclCommand;
use Vivace\AdminBundle\Tests\Fixtures\Entity\Foo;
use Vivace\AdminBundle\Util\ObjectAclManipulatorInterface;

/**
 * @author Javier Spagnoletti <phansys@gmail.com>
 */
final class GenerateObjectAclCommandTest extends TestCase
{
    private Container $container;

    protected function setUp(): void
    {
        parent::setUp();

        $this->container = new Container();
    }

    public function testExecuteWithDeprecatedDoctrineService(): void
    {
        $pool = new Pool($this->container);

        $command = new GenerateObjectAclCommand($pool, []);

        $application = new Application();
        CommandHelper::addCommandToApplication($application, $command);

        $command = $application->find('vivace:admin:generate-object-acl');
        $commandTester = new CommandTester($command);
        $commandTester->execute(['command' => $command->getName()]);

        static::assertMatchesRegularExpression('/No manipulators are implemented : ignoring/', $commandTester->getDisplay());
    }

    public function testExecuteWithEmptyManipulators(): void
    {
        $pool = new Pool($this->container);

        $command = new GenerateObjectAclCommand($pool, []);

        $application = new Application();
        CommandHelper::addCommandToApplication($application, $command);

        $command = $application->find('vivace:admin:generate-object-acl');
        $commandTester = new CommandTester($command);
        $commandTester->execute(['command' => $command->getName()]);

        static::assertMatchesRegularExpression('/No manipulators are implemented : ignoring/', $commandTester->getDisplay());
    }

    public function testExecuteWithManipulatorNotFound(): void
    {
        $admin = static::createStub(AbstractAdmin::class);
        $container = new Container();
        $container->set('acme.admin.foo', $admin);
        $pool = new Pool($container, ['acme.admin.foo']);

        $admin->setManagerType('bar');

        $aclObjectManipulators = [
            'bar' => static::createStub(ObjectAclManipulatorInterface::class),
        ];

        $command = new GenerateObjectAclCommand($pool, $aclObjectManipulators);

        $application = new Application();
        CommandHelper::addCommandToApplication($application, $command);

        $command = $application->find('vivace:admin:generate-object-acl');
        $commandTester = new CommandTester($command);
        $commandTester->execute(['command' => $command->getName()]);

        static::assertMatchesRegularExpression('/Admin class is using a manager type that has no manipulator implemented : ignoring/', $commandTester->getDisplay());
    }

    public function testExecuteWithManipulator(): void
    {
        $admin = static::createStub(AbstractAdmin::class);
        $container = new Container();
        $container->set('acme.admin.foo', $admin);
        $pool = new Pool($container, ['acme.admin.foo']);

        $admin->setManagerType('bar');

        $manipulator = $this->createMock(ObjectAclManipulatorInterface::class);
        $manipulator->expects(static::once())->method('batchConfigureAcls')
            ->with(static::isInstanceOf(StreamOutput::class), $admin, null);

        $aclObjectManipulators = [
            'vivace.admin.manipulator.acl.object.bar' => $manipulator,
        ];

        $command = new GenerateObjectAclCommand($pool, $aclObjectManipulators);

        $application = new Application();
        CommandHelper::addCommandToApplication($application, $command);

        $command = $application->find('vivace:admin:generate-object-acl');
        $commandTester = new CommandTester($command);
        $commandTester->execute(['command' => $command->getName()]);
    }

    public function testExecuteWithUserModel(): void
    {
        $admin = static::createStub(AbstractAdmin::class);
        $container = new Container();
        $container->set('acme.admin.foo', $admin);
        $pool = new Pool($container, ['acme.admin.foo']);

        $admin->setManagerType('bar');

        $manipulator = $this->createMock(ObjectAclManipulatorInterface::class);
        $manipulator
            ->expects(static::once())
            ->method('batchConfigureAcls')
            ->with(
                static::isInstanceOf(StreamOutput::class),
                $admin,
                static::callback(static fn (UserSecurityIdentity $userSecurityIdentity): bool => Foo::class === $userSecurityIdentity->getClass())
            );

        $aclObjectManipulators = [
            'vivace.admin.manipulator.acl.object.bar' => $manipulator,
        ];

        $command = new GenerateObjectAclCommand($pool, $aclObjectManipulators);

        $application = new Application();
        CommandHelper::addCommandToApplication($application, $command);

        $command = $application->find('vivace:admin:generate-object-acl');
        $commandTester = new CommandTester($command);
        $commandTester->execute([
            'command' => $command->getName(),
            '--user_model' => Foo::class,
            '--object_owner' => true,
        ]);
    }
}
