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

namespace Vivace\Twig\Tests\Bridge\Symfony\DependencyInjection;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use Vivace\Twig\Bridge\Symfony\DependencyInjection\VivaceTwigExtension;

final class VivaceTwigExtensionTest extends AbstractExtensionTestCase
{
    public function testHasFormTypeParameter(): void
    {
        $this->load();

        $this->assertContainerBuilderHasParameter('vivace.twig.form_type', 'standard');
    }

    protected function getContainerExtensions(): array
    {
        return [
            new VivaceTwigExtension(),
        ];
    }
}
