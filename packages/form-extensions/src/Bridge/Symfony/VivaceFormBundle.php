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

namespace Vivace\Form\Bridge\Symfony;

use Symfony\Component\HttpKernel\Bundle\Bundle;
use Vivace\Form\Bridge\Symfony\DependencyInjection\VivaceFormExtension;

final class VivaceFormBundle extends Bundle
{
    protected function getContainerExtensionClass(): string
    {
        return VivaceFormExtension::class;
    }
}
