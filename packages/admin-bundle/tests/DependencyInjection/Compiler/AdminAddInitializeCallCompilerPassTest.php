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

namespace Vivace\AdminBundle\Tests\DependencyInjection\Compiler;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Vivace\AdminBundle\DependencyInjection\Admin\TaggedAdminInterface;
use Vivace\AdminBundle\DependencyInjection\Compiler\AdminAddInitializeCallCompilerPass;
use Vivace\AdminBundle\Tests\App\Admin\FooAdmin;

final class AdminAddInitializeCallCompilerPassTest extends TestCase
{
    public function testProcess(): void
    {
        $builder = new ContainerBuilder();
        $builder->register('foo', FooAdmin::class)
            ->addTag(TaggedAdminInterface::ADMIN_TAG);

        (new AdminAddInitializeCallCompilerPass())->process($builder);

        static::assertSame([['initialize', []]], $builder->getDefinition('foo')->getMethodCalls());
    }
}
