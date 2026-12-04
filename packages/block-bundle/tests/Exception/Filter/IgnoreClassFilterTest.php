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

namespace Vivace\BlockBundle\Tests\Exception\Renderer;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Vivace\BlockBundle\Exception\Filter\IgnoreClassFilter;
use Vivace\BlockBundle\Model\BlockInterface;

/**
 * @author Olivier Paradis <paradis.olivier@gmail.com>
 */
final class IgnoreClassFilterTest extends TestCase
{
    public function testWithInheritedException(): void
    {
        $exception = static::createStub(NotFoundHttpException::class);
        $block = static::createStub(BlockInterface::class);
        $filter = new IgnoreClassFilter(\RuntimeException::class);

        $result = $filter->handle($exception, $block);

        static::assertFalse($result, 'Should NOT handle it since NotFoundHttpException inherits RuntimeException');
    }

    public function testWithNonInheritedException(): void
    {
        $exception = static::createStub(\Exception::class);
        $block = static::createStub(BlockInterface::class);
        $filter = new IgnoreClassFilter(\RuntimeException::class);

        $result = $filter->handle($exception, $block);

        static::assertTrue($result, 'Should handle it since an \Exception does not inherit RuntimeException');
    }
}
