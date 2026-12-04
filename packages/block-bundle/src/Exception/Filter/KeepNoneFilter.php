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

namespace Vivace\BlockBundle\Exception\Filter;

use Vivace\BlockBundle\Model\BlockInterface;

/**
 * This filters will ignore all exceptions.
 *
 * @author Olivier Paradis <paradis.olivier@gmail.com>
 */
final class KeepNoneFilter implements FilterInterface
{
    public function handle(\Throwable $exception, BlockInterface $block): bool
    {
        return false;
    }
}
