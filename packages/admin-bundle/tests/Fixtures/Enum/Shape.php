<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Vivace\AdminBundle\Tests\Fixtures\Enum;

/**
 * An enum without backing value, which cannot be encoded as JSON.
 */
enum Shape
{
    case Circle;
    case Square;
}
