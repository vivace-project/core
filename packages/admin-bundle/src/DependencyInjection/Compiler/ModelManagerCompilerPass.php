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
use Symfony\Component\DependencyInjection\Exception\LogicException;
use Vivace\AdminBundle\Model\ModelManagerInterface;

/**
 * This class injects available model managers to services which depend on them.
 *
 * @internal
 *
 * @author Gaurav Singh Faudjdar <faujdar@gmail.com>
 */
final class ModelManagerCompilerPass implements CompilerPassInterface
{
    public const MANAGER_TAG = 'vivace.admin.manager';

    public function process(ContainerBuilder $container): void
    {
        $availableManagers = [];

        foreach ($container->findTaggedServiceIds(self::MANAGER_TAG) as $id => $tags) {
            $definition = $container->findDefinition($id);

            $class = $definition->getClass();
            if (null === $class || !is_subclass_of($class, ModelManagerInterface::class)) {
                throw new LogicException(\sprintf(
                    'Service "%s" must implement `%s`.',
                    $id,
                    ModelManagerInterface::class
                ));
            }

            $availableManagers[$id] = $definition;
        }

        if ($container->hasDefinition('vivace.admin.maker')) {
            $adminMaker = $container->getDefinition('vivace.admin.maker');

            $adminMaker->replaceArgument(1, $availableManagers);
        }
    }
}
