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

namespace Vivace\AdminBundle\Tests\ArgumentResolver;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\ArgumentResolver\AdminValueResolver;
use Vivace\AdminBundle\Request\AdminFetcher;
use Vivace\AdminBundle\Tests\Fixtures\Admin\CommentAdmin;
use Vivace\AdminBundle\Tests\Fixtures\Admin\PostAdmin;

final class AdminValueResolverTest extends TestCase
{
    #[DataProvider('provideWithInvalidDataCases')]
    public function testWithInvalidData(Request $request, ArgumentMetadata $argumentMetadata): void
    {
        $admin = new PostAdmin();
        $admin->setCode('vivace.admin.post');

        $container = new Container();
        $container->set('vivace.admin.post', $admin);

        $adminFetcher = new AdminFetcher(new Pool($container, ['vivace.admin.post']));
        $adminValueResolver = new AdminValueResolver($adminFetcher);

        static::assertFalse($adminValueResolver->supports($request, $argumentMetadata));
        static::assertSame(
            [],
            $adminValueResolver->resolve($request, $argumentMetadata)
        );
    }

    /**
     * @phpstan-return iterable<array-key, array{Request, ArgumentMetadata}>
     */
    public static function provideWithInvalidDataCases(): iterable
    {
        yield 'Object with no type' => [
            static::createRequest(),
            static::createArgumentMetadata('_vivace_admin'),
        ];

        yield 'Object must implement AdminInterface' => [
            static::createRequest(),
            static::createArgumentMetadata('_vivace_admin', self::class),
        ];

        yield 'Admin code must be passed' => [
            static::createRequest(),
            static::createArgumentMetadata('_vivace_admin', PostAdmin::class),
        ];

        yield 'Admin code must exist' => [
            static::createRequest(['_vivace_admin' => 'non_existing']),
            static::createArgumentMetadata('_vivace_admin', PostAdmin::class),
        ];

        yield 'Admin fetched must be of the type specified in the action' => [
            static::createRequest(['_vivace_admin' => 'vivace.admin.post']),
            static::createArgumentMetadata('_vivace_admin', CommentAdmin::class),
        ];

        yield 'Admin code from the query string is not used' => [
            new Request(['_vivace_admin' => 'vivace.admin.post']),
            static::createArgumentMetadata('admin', PostAdmin::class),
        ];

        yield 'Admin code from the request body is not used' => [
            new Request([], ['_vivace_admin' => 'vivace.admin.post']),
            static::createArgumentMetadata('admin', PostAdmin::class),
        ];
    }

    public function testResolvesAdminClass(): void
    {
        $admin = new PostAdmin();
        $admin->setCode('vivace.admin.post');

        $container = new Container();
        $container->set('vivace.admin.post', $admin);

        $adminFetcher = new AdminFetcher(new Pool($container, ['vivace.admin.post']));
        $adminValueResolver = new AdminValueResolver($adminFetcher);

        $request = static::createRequest(['_vivace_admin' => 'vivace.admin.post']);
        $argumentMetadata = static::createArgumentMetadata('_vivace_admin', PostAdmin::class);

        static::assertTrue($adminValueResolver->supports($request, $argumentMetadata));
        static::assertSame(
            [$admin],
            $adminValueResolver->resolve($request, $argumentMetadata)
        );
    }

    public function testResolvesAdminInterface(): void
    {
        $admin = new PostAdmin();
        $admin->setCode('vivace.admin.post');

        $container = new Container();
        $container->set('vivace.admin.post', $admin);

        $adminFetcher = new AdminFetcher(new Pool($container, ['vivace.admin.post']));
        $adminValueResolver = new AdminValueResolver($adminFetcher);

        $request = static::createRequest(['_vivace_admin' => 'vivace.admin.post']);
        $argumentMetadata = static::createArgumentMetadata('_vivace_admin', AdminInterface::class);

        static::assertTrue($adminValueResolver->supports($request, $argumentMetadata));
        static::assertSame(
            [$admin],
            $adminValueResolver->resolve($request, $argumentMetadata)
        );
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private static function createRequest(array $attributes = []): Request
    {
        return new Request([], [], $attributes);
    }

    private static function createArgumentMetadata(string $name, ?string $type = null): ArgumentMetadata
    {
        return new ArgumentMetadata($name, $type, false, false, null);
    }
}
