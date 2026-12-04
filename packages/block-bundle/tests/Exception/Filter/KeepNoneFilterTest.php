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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Vivace\BlockBundle\Exception\Filter\KeepNoneFilter;
use Vivace\BlockBundle\Model\BlockInterface;

/**
 * @author Olivier Paradis <paradis.olivier@gmail.com>
 */
final class KeepNoneFilterTest extends TestCase
{
    #[DataProvider('provideFilterCases')]
    public function testFilter(\Exception $exception): void
    {
        $block = static::createStub(BlockInterface::class);
        $filter = new KeepNoneFilter();

        $result = $filter->handle($exception, $block);

        static::assertFalse($result, 'Should handle no exceptions');
    }

    /**
     * @return iterable<array-key, array{\Exception}>
     */
    public static function provideFilterCases(): iterable
    {
        yield [new \Exception()];
        yield [new \RuntimeException()];
    }
}
