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

namespace Vivace\BlockBundle\Block;

use Vivace\BlockBundle\Exception\BlockNotFoundException;
use Vivace\BlockBundle\Model\BlockInterface;

interface BlockLoaderInterface
{
    /**
     * @param string|array<string, mixed> $configuration
     *
     * @throws BlockNotFoundException if no block with that name is found
     */
    public function load($configuration): BlockInterface;

    /**
     * @param string|array<string, mixed> $configuration
     */
    public function support($configuration): bool;

    public function exists(string $type): bool;
}
