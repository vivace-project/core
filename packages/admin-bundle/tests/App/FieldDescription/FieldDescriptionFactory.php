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

namespace Vivace\AdminBundle\Tests\App\FieldDescription;

use Vivace\AdminBundle\FieldDescription\FieldDescriptionFactoryInterface;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

final class FieldDescriptionFactory implements FieldDescriptionFactoryInterface
{
    public function create(string $class, string $name, array $options = []): FieldDescriptionInterface
    {
        return new FieldDescription($name, $options);
    }
}
