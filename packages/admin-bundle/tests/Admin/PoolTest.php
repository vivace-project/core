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

namespace Vivace\AdminBundle\Tests\Admin;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\Exception\AdminCodeNotFoundException;
use Vivace\AdminBundle\Exception\TooManyAdminClassException;

/**
 * @phpstan-import-type Group from Pool
 */
final class PoolTest extends TestCase
{
    private Container $container;

    private Pool $pool;

    protected function setUp(): void
    {
        $this->container = new Container();
        $this->pool = new Pool($this->container);
    }

    /**
     * NEXT_MAJOR: Remove this test.
     */
    #[IgnoreDeprecations]
    public function testGetDashboardGroupsForLegacyAdmin(): void
    {
        $adminGroup1 = $this->createMock(AdminInterface::class);
        $adminGroup1->expects(static::once())->method('showIn')->willReturn(true);

        $adminGroup2 = $this->createMock(AdminInterface::class);
        $adminGroup2->expects(static::once())->method('showIn')->willReturn(false);

        $adminGroup3 = $this->createMock(AdminInterface::class);
        $adminGroup3->expects(static::once())->method('showIn')->willReturn(false);

        $this->container->set('vivace.user.admin.group1', $adminGroup1);
        $this->container->set('vivace.user.admin.group2', $adminGroup2);
        $this->container->set('vivace.user.admin.group3', $adminGroup3);

        $pool = new Pool(
            $this->container,
            ['vivace.user.admin.group1', 'vivace.user.admin.group2', 'vivace.user.admin.group3'],
            [
                'adminGroup1' => $this->getGroupArray('vivace.user.admin.group1'),
                'adminGroup2' => $this->getGroupArray('vivace.user.admin.group2'),
                'adminGroup3' => $this->getGroupArray('vivace.user.admin.group3'),
                'adminGroup4' => $this->getGroupArray(),
            ]
        );

        $groups = $pool->getDashboardGroups();

        static::assertCount(1, $groups);
        static::assertSame($adminGroup1, $groups['adminGroup1']['items'][0]);
    }

    public function testGetDashboardGroups(): void
    {
        // NEXT_MAJOR: Use $this->createMock(AdminInterface::class);
        $adminGroup1 = $this->createMock(NextMajorAdminInterface::class);
        $adminGroup1->expects(static::once())->method('showInDashboard')->willReturn(true);

        // NEXT_MAJOR: Use $this->createMock(AdminInterface::class);
        $adminGroup2 = $this->createMock(NextMajorAdminInterface::class);
        $adminGroup2->expects(static::once())->method('showInDashboard')->willReturn(false);

        // NEXT_MAJOR: Use $this->createMock(AdminInterface::class);
        $adminGroup3 = $this->createMock(NextMajorAdminInterface::class);
        $adminGroup3->expects(static::once())->method('showInDashboard')->willReturn(false);

        $this->container->set('vivace.user.admin.group1', $adminGroup1);
        $this->container->set('vivace.user.admin.group2', $adminGroup2);
        $this->container->set('vivace.user.admin.group3', $adminGroup3);

        $pool = new Pool(
            $this->container,
            ['vivace.user.admin.group1', 'vivace.user.admin.group2', 'vivace.user.admin.group3'],
            [
                'adminGroup1' => $this->getGroupArray('vivace.user.admin.group1'),
                'adminGroup2' => $this->getGroupArray('vivace.user.admin.group2'),
                'adminGroup3' => $this->getGroupArray('vivace.user.admin.group3'),
                'adminGroup4' => $this->getGroupArray(),
            ]
        );

        $groups = $pool->getDashboardGroups();

        static::assertCount(1, $groups);
        static::assertSame($adminGroup1, $groups['adminGroup1']['items'][0]);
    }

    public function testGetAdminForClassWithTooManyRegisteredAdmin(): void
    {
        $class = \stdClass::class;

        $pool = new Pool($this->container, ['vivace.user.admin.group1'], [], [
            $class => ['vivace.user.admin.group1', 'vivace.user.admin.group2'],
        ]);

        static::assertTrue($pool->hasAdminByClass($class));

        $this->expectException(TooManyAdminClassException::class);

        $pool->getAdminByClass($class);
    }

    public function testGetAdminForClassWithTooManyRegisteredAdminButOneDefaultAdmin(): void
    {
        $class = \stdClass::class;

        $this->container->set('vivace.user.admin.group1', static::createStub(AdminInterface::class));

        $pool = new Pool($this->container, ['vivace.user.admin.group1'], [], [
            $class => [Pool::DEFAULT_ADMIN_KEY => 'vivace.user.admin.group1', 'vivace.user.admin.group2'],
        ]);

        static::assertTrue($pool->hasAdminByClass($class));
        static::assertInstanceOf(AdminInterface::class, $pool->getAdminByClass($class));
    }

    public function testGetAdminForClassWhenAdminClassIsSet(): void
    {
        $class = \stdClass::class;

        $this->container->set('vivace.user.admin.group1', static::createStub(AdminInterface::class));

        $pool = new Pool($this->container, ['vivace.user.admin.group1'], [], [$class => ['vivace.user.admin.group1']]);

        static::assertTrue($pool->hasAdminByClass($class));
        static::assertInstanceOf(AdminInterface::class, $pool->getAdminByClass($class));
    }

    public function testGetInstanceWithUndefinedServiceId(): void
    {
        $this->expectException(AdminCodeNotFoundException::class);
        $this->expectExceptionMessage('Admin service "vivace.news.admin.post" not found in admin pool.');

        $this->pool->getInstance('vivace.news.admin.post');
    }

    public function testGetInstanceWithUndefinedServiceIdAndExistsOther(): void
    {
        $pool = new Pool($this->container, [
            'vivace.news.admin.post',
            'vivace.news.admin.category',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Admin service "vivace.news.admin.pos" not found in admin pool. Did you mean "vivace.news.admin.post" or one of those: [vivace.news.admin.category]?');

        $pool->getInstance('vivace.news.admin.pos');
    }

    public function testGetAdminByAdminCode(): void
    {
        $this->container->set('vivace.news.admin.post', static::createStub(AdminInterface::class));

        $pool = new Pool($this->container, ['vivace.news.admin.post']);

        static::assertInstanceOf(AdminInterface::class, $pool->getAdminByAdminCode('vivace.news.admin.post'));
    }

    public function testGetAdminByAdminCodeForChildClass(): void
    {
        $adminMock = $this->createMock(AdminInterface::class);
        $adminMock
            ->method('hasChild')
            ->willReturn(true);

        $childAdmin = static::createStub(AdminInterface::class);

        $adminMock->expects(static::once())
            ->method('getChild')
            ->with(static::equalTo('vivace.news.admin.comment'))
            ->willReturn($childAdmin);

        $this->container->set('vivace.news.admin.post', $adminMock);

        $pool = new Pool($this->container, ['vivace.news.admin.post', 'vivace.news.admin.comment']);

        static::assertSame($childAdmin, $pool->getAdminByAdminCode('vivace.news.admin.post|vivace.news.admin.comment'));
    }

    public function testGetAdminByAdminCodeWithInvalidCode(): void
    {
        $adminMock = $this->createMock(AdminInterface::class);
        $adminMock
            ->method('hasChild')
            ->willReturn(false);

        $this->container->set('vivace.news.admin.post', $adminMock);
        $pool = new Pool($this->container, ['vivace.news.admin.post']);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Argument 1 passed to Vivace\AdminBundle\Admin\Pool::getAdminByAdminCode() must contain a valid admin reference, "vivace.news.admin.invalid" found at "vivace.news.admin.post|vivace.news.admin.invalid".');

        $pool->getAdminByAdminCode('vivace.news.admin.post|vivace.news.admin.invalid');
    }

    public function testGetAdminByAdminCodeWithCodeNotChild(): void
    {
        $adminMock = $this->createMock(AdminInterface::class);
        $adminMock
            ->method('hasChild')
            ->willReturn(false);
        $adminMock
            ->method('getCode')
            ->willReturn('vivace.news.admin.post');

        $this->container->set('vivace.news.admin.post', $adminMock);
        $pool = new Pool($this->container, ['vivace.news.admin.post', 'vivace.news.admin.valid']);

        $this->expectException(AdminCodeNotFoundException::class);
        $this->expectExceptionMessage('Argument 1 passed to Vivace\AdminBundle\Admin\Pool::getAdminByAdminCode() must contain a valid admin hierarchy, "vivace.news.admin.valid" is not a valid child for "vivace.news.admin.post"');

        $pool->getAdminByAdminCode('vivace.news.admin.post|vivace.news.admin.valid');
    }

    #[DataProvider('provideGetAdminByAdminCodeWithInvalidRootCodeCases')]
    public function testGetAdminByAdminCodeWithInvalidRootCode(string $adminId): void
    {
        $adminMock = $this->createMock(AdminInterface::class);
        $adminMock->expects(static::never())
            ->method('hasChild');

        $pool = new Pool($this->container, [$adminId]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Admin code must contain a valid admin reference, empty string given.');
        $pool->getAdminByAdminCode($adminId);
    }

    /**
     * @phpstan-return iterable<array-key, array{string}>
     */
    public static function provideGetAdminByAdminCodeWithInvalidRootCodeCases(): iterable
    {
        yield [''];
        yield ['   '];
        yield ['|vivace.news.admin.child_of_empty_code'];
    }

    #[DataProvider('provideGetAdminByAdminCodeWithInvalidChildCodeCases')]
    public function testGetAdminByAdminCodeWithInvalidChildCode(string $adminId): void
    {
        $adminMock = $this->createMock(AdminInterface::class);
        $adminMock
            ->method('hasChild')
            ->willReturn(false);
        $adminMock->expects(static::never())
            ->method('getChild');

        $this->container->set('admin1', $adminMock);
        $pool = new Pool($this->container, ['admin1']);

        $this->expectException(AdminCodeNotFoundException::class);
        $this->expectExceptionMessageMatches(\sprintf(
            '{^Argument 1 passed to Vivace\\\AdminBundle\\\Admin\\\Pool::getAdminByAdminCode\(\) must contain a valid admin reference, "[^"]+" found at "%s"\.$}',
            $adminId
        ));

        $pool->getAdminByAdminCode($adminId);
    }

    /**
     * @phpstan-return iterable<array-key, array{string}>
     */
    public static function provideGetAdminByAdminCodeWithInvalidChildCodeCases(): iterable
    {
        yield ['admin1|'];
        yield ['admin1|nonexistent_code'];
        yield ['admin1||admin3'];
    }

    #[DataProvider('provideHasAdminByAdminCodeCases')]
    public function testHasAdminByAdminCode(string $adminId): void
    {
        $adminMock = $this->createMock(AdminInterface::class);

        if (str_contains($adminId, '|')) {
            $childAdminMock = $this->createMock(AdminInterface::class);
            $adminMock
                ->method('hasChild')
                ->willReturn(true);
            $adminMock->expects(static::once())
                ->method('getChild')
                ->with(static::equalTo('vivace.news.admin.comment'))
                ->willReturn($childAdminMock);
        } else {
            $adminMock->expects(static::never())
                ->method('hasChild');
            $adminMock->expects(static::never())
                ->method('getChild');
        }

        $this->container->set('vivace.news.admin.post', $adminMock);

        $pool = new Pool($this->container, ['vivace.news.admin.post', 'vivace.news.admin.comment']);

        static::assertTrue($pool->hasAdminByAdminCode($adminId));
    }

    /**
     * @phpstan-return iterable<array-key, array{string}>
     */
    public static function provideHasAdminByAdminCodeCases(): iterable
    {
        yield ['vivace.news.admin.post'];
        yield ['vivace.news.admin.post|vivace.news.admin.comment'];
    }

    #[DataProvider('provideHasAdminByAdminCodeWithInvalidCodesCases')]
    public function testHasAdminByAdminCodeWithInvalidCodes(string $adminId): void
    {
        $adminMock = $this->createMock(AdminInterface::class);
        $adminMock
            ->method('hasChild')
            ->willReturn(false);
        $adminMock->expects(static::never())
            ->method('getChild');

        static::assertFalse($this->pool->hasAdminByAdminCode($adminId));
    }

    /**
     * @phpstan-return iterable<array-key, array{string}>
     */
    public static function provideHasAdminByAdminCodeWithInvalidCodesCases(): iterable
    {
        yield [''];
        yield ['   '];
        yield ['|vivace.news.admin.child_of_empty_code'];
    }

    public function testHasAdminByAdminCodeWithNonExistentCode(): void
    {
        static::assertFalse($this->pool->hasAdminByAdminCode('vivace.news.admin.nonexistent_code'));
    }

    #[DataProvider('provideHasAdminByAdminCodeWithInvalidChildCodesCases')]
    public function testHasAdminByAdminCodeWithInvalidChildCodes(string $adminId): void
    {
        $adminMock = $this->createMock(AdminInterface::class);
        $adminMock
            ->method('hasChild')
            ->willReturn(false);
        $adminMock->expects(static::never())
            ->method('getChild');

        $this->container->set('vivace.news.admin.post', $adminMock);

        static::assertFalse($this->pool->hasAdminByAdminCode($adminId));
    }

    /**
     * @phpstan-return iterable<array-key, array{string}>
     */
    public static function provideHasAdminByAdminCodeWithInvalidChildCodesCases(): iterable
    {
        yield ['vivace.news.admin.post|'];
        yield ['vivace.news.admin.post|nonexistent_code'];
        yield ['vivace.news.admin.post||admin3'];
    }

    public function testGetAdminClasses(): void
    {
        $class = \stdClass::class;

        $pool = new Pool($this->container, [], [], [$class => ['vivace.user.admin.group1']]);
        static::assertSame([$class => ['vivace.user.admin.group1']], $pool->getAdminClasses());
    }

    public function testGetAdminGroups(): void
    {
        $groups = [
            'vivace.user.admin.group1' => [
                'label' => 'label',
                'icon' => 'icon',
                'translation_domain' => 'admin_domain',
                'items' => [],
                'keep_open' => false,
                'on_top' => false,
                'roles' => [],
            ],
        ];

        $pool = new Pool($this->container, [], $groups);
        static::assertSame($groups, $pool->getAdminGroups());
    }

    public function testGetAdminServiceCodes(): void
    {
        $pool = new Pool($this->container, ['vivace.user.admin.group1', 'vivace.user.admin.group2', 'vivace.user.admin.group3']);
        static::assertSame(['vivace.user.admin.group1', 'vivace.user.admin.group2', 'vivace.user.admin.group3'], $pool->getAdminServiceCodes());
    }

    /**
     * @phpstan-return Group
     */
    private function getGroupArray(?string $serviceId = null): array
    {
        $item = [
            'label' => '',
            'route' => '',
            'route_absolute' => false,
            'route_params' => [],
            'roles' => [],
        ];

        if (null !== $serviceId) {
            $item['admin'] = $serviceId;
        }

        return [
            'label' => '',
            'translation_domain' => '',
            'icon' => '',
            'items' => [$item],
            'keep_open' => false,
            'on_top' => false,
            'roles' => [],
        ];
    }
}
