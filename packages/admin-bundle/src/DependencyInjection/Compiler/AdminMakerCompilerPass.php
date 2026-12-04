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

namespace Vivace\AdminBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * @internal
 */
final class AdminMakerCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('vivace.admin.maker')) {
            return;
        }

        if (!$container->hasParameter('vivace.admin.configuration.default_controller')) {
            return;
        }

        $defaultController = $container->getParameter('vivace.admin.configuration.default_controller');
        \assert(\is_string($defaultController));

        if (!$container->hasDefinition($defaultController)) {
            return;
        }

        $adminMaker = $container->getDefinition('vivace.admin.maker');
        $controllerDefinition = $container->getDefinition($defaultController);

        $adminMaker->replaceArgument(2, $controllerDefinition->getClass());
    }
}
