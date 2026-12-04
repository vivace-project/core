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

namespace Vivace\AdminBundle;

use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use Vivace\AdminBundle\DependencyInjection\Compiler\AddAuditReadersCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\AddDependencyCallsCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\AddFilterTypeCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\AdminAddInitializeCallCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\AdminMakerCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\AdminSearchCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\ExtensionCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\GlobalVariablesCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\ModelManagerCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\ObjectAclManipulatorCompilerPass;
use Vivace\AdminBundle\DependencyInjection\Compiler\TwigStringExtensionCompilerPass;

final class VivaceAdminBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new AddDependencyCallsCompilerPass());
        $container->addCompilerPass(new AddFilterTypeCompilerPass());
        $container->addCompilerPass(new AdminSearchCompilerPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, -1);
        $container->addCompilerPass(new ExtensionCompilerPass());
        $container->addCompilerPass(new GlobalVariablesCompilerPass());
        $container->addCompilerPass(new ModelManagerCompilerPass());
        $container->addCompilerPass(new ObjectAclManipulatorCompilerPass());
        $container->addCompilerPass(new TwigStringExtensionCompilerPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 1);
        $container->addCompilerPass(new AdminMakerCompilerPass());
        $container->addCompilerPass(new AddAuditReadersCompilerPass());
        $container->addCompilerPass(new AdminAddInitializeCallCompilerPass(), PassConfig::TYPE_BEFORE_REMOVING, -100);
    }
}
