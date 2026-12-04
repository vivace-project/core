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

namespace Vivace\AdminBundle\Exception;

/**
 * @author Morgan Abraham <morgan@geekimo.me>
 */
final class AbstractClassException extends \InvalidArgumentException
{
    /**
     * @param class-string $class
     */
    public function __construct(string $class)
    {
        parent::__construct(\sprintf('Cannot initialize abstract class: %s', $class));
    }
}
