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

namespace Vivace\BlockBundle\Util;

use Doctrine\Common\Collections\ReadableCollection;
use Vivace\BlockBundle\Model\BlockInterface;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * @phpstan-extends \RecursiveArrayIterator<int, BlockInterface>
 */
final class RecursiveBlockIterator extends \RecursiveArrayIterator
{
    /**
     * @param ReadableCollection<int, BlockInterface>|array<BlockInterface> $array
     */
    public function __construct($array)
    {
        if ($array instanceof ReadableCollection) {
            $array = $array->toArray();
        }

        parent::__construct($array);
    }

    /**
     * @phpstan-return RecursiveBlockIterator
     */
    public function getChildren(): self
    {
        $current = $this->current();
        \assert(null !== $current);

        return new self($current->getChildren());
    }

    public function hasChildren(): bool
    {
        $current = $this->current();
        \assert(null !== $current);

        return $current->hasChild();
    }
}
