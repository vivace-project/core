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

use Vivace\BlockBundle\Form\Type\ContainerTemplateType;
use Vivace\BlockBundle\Form\Type\ServiceListType;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set('vivace.block.form.type.block', ServiceListType::class)
        ->tag('form.type', ['alias' => 'vivace_block_service_choice'])
        ->args([
            service('vivace.block.manager'),
        ]);

    $services->set('vivace.block.form.type.container_template', ContainerTemplateType::class)
        ->tag('form.type', ['alias' => 'vivace_type_container_template_choice'])
        ->args([
            abstract_arg('template choices array'),
        ]);
};
