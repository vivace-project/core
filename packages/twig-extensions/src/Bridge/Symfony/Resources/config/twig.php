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

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Vivace\Twig\Extension\FormTypeExtension;
use Vivace\Twig\Extension\StatusExtension;
use Vivace\Twig\Extension\StatusRuntime;
use Vivace\Twig\Extension\TemplateExtension;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.twig.extension.wrapping', FormTypeExtension::class)
            ->tag('twig.extension')
            ->args([param('vivace.twig.form_type')])

        ->set('vivace.twig.status_runtime', StatusRuntime::class)
            ->tag('twig.runtime')

        ->set('vivace.twig.status_extension', StatusExtension::class)
            ->tag('twig.extension')

        ->set('vivace.twig.template_extension', TemplateExtension::class)
            ->tag('twig.extension')
            ->args([param('kernel.debug')]);
};
