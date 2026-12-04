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
use Vivace\AdminBundle\Tests\Admin\NextMajorAdminInterface;
use Vivace\AdminBundle\Twig\Extension\GroupExtension;
use Vivace\AdminBundle\Twig\GroupRuntime;

/**
 * NEXT_MAJOR: Remove this test.
 */
#[IgnoreDeprecations]
final class GroupExtensionTest extends TestCase
{
    public function testGetDashboardGroupsWithCreatableAdmins(): void
    {
        $container = new Container();
        $pool = new Pool($container, ['vivace_admin_non_creatable', 'vivace_admin_creatable'], [
            'group_without_creatable' => [
                'label' => 'non_creatable',
                'translation_domain' => 'default',
                'icon' => 'icon1',
                'items' => [
                    [
                        'admin' => 'vivace_admin_non_creatable',
                        'label' => 'admin1',
                        'roles' => [],
                        'route' => 'foo',
                        'route_params' => [],
                        'route_absolute' => false,
                    ],
                ],
                'keep_open' => false,
                'on_top' => false,
                'roles' => [],
            ],
            'group_with_creatable' => [
                'label' => 'creatable',
                'translation_domain' => 'default',
                'icon' => 'icon2',
                'items' => [
                    [
                        'admin' => 'vivace_admin_creatable',
                        'label' => 'admin1',
                        'roles' => [],
                        'route' => 'foo',
                        'route_params' => [],
                        'route_absolute' => false,
                    ],
                ],
                'keep_open' => false,
                'on_top' => false,
                'roles' => [],
            ],
        ]);
        $twigExtension = new GroupExtension(new GroupRuntime($pool));

        // NEXT_MAJOR: Use createMock instead.
        $adminNonCreatable = $this->createMock(AdminInterface::class);
        $adminCreatable = $this->createMock(NextMajorAdminInterface::class);

        $container->set('vivace_admin_non_creatable', $adminNonCreatable);
        $container->set('vivace_admin_creatable', $adminCreatable);

        $adminCreatable
            ->method('showInDashboard')
            ->willReturn(true);

        $adminCreatable
            ->method('hasRoute')
            ->with('create')
            ->willReturn(true);

        $adminCreatable
            ->method('hasAccess')
            ->with('create')
            ->willReturn(true);

        $adminNonCreatable
            ->method('hasAccess')
            ->with('create')
            ->willReturn(false);

        static::assertSame([
            [
                'items' => [
                    $adminCreatable,
                ],
                'label' => 'creatable',
                'translation_domain' => 'default',
                'icon' => 'icon2',
                'keep_open' => false,
                'on_top' => false,
                'roles' => [],
            ],
        ], $twigExtension->getDashboardGroupsWithCreatableAdmins());
    }
}
