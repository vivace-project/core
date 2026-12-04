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

use Doctrine\ORM\EntityManager;
use Vivace\AdminBundle\FieldDescription\TypeGuesserChain;
use Vivace\AdminORMBundle\Builder\DatagridBuilder;
use Vivace\AdminORMBundle\Builder\FormContractor;
use Vivace\AdminORMBundle\Builder\ListBuilder;
use Vivace\AdminORMBundle\Builder\ShowBuilder;
use Vivace\AdminORMBundle\Exporter\DataSource;
use Vivace\AdminORMBundle\FieldDescription\FieldDescriptionFactory;
use Vivace\AdminORMBundle\FieldDescription\FilterTypeGuesser;
use Vivace\AdminORMBundle\FieldDescription\TypeGuesser;
use Vivace\AdminORMBundle\Model\ModelManager;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.entity_manager', EntityManager::class)
            ->args([
                param('vivace_admin_orm.entity_manager'),
            ])
            ->factory([service('doctrine'), 'getManager'])

        ->set('vivace.admin.manager.orm', ModelManager::class)
            ->public()
            ->tag('vivace.admin.manager')
            ->args([
                service('doctrine'),
                service('property_accessor'),
            ])

        ->set('vivace.admin.builder.orm_form', FormContractor::class)
            ->args([
                service('form.factory'),
                service('form.registry'),
            ])

        ->set('vivace.admin.builder.orm_list', ListBuilder::class)
            ->args([
                service('vivace.admin.guesser.orm_list_chain'),
                abstract_arg('list type templates'),
            ])

        ->set('vivace.admin.guesser.orm_list', TypeGuesser::class)
            ->tag('vivace.admin.guesser.orm_list')

        ->set('vivace.admin.guesser.orm_list_chain', TypeGuesserChain::class)
            ->args([
                abstract_arg('guessers'),
            ])

        ->set('vivace.admin.builder.orm_show', ShowBuilder::class)
            ->args([
                service('vivace.admin.guesser.orm_show_chain'),
                abstract_arg('show type templates'),
            ])

        ->set('vivace.admin.guesser.orm_show', TypeGuesser::class)
            ->tag('vivace.admin.guesser.orm_show')

        ->set('vivace.admin.guesser.orm_show_chain', TypeGuesserChain::class)
            ->args([
                abstract_arg('guessers'),
            ])

        ->set('vivace.admin.builder.orm_datagrid', DatagridBuilder::class)
            ->args([
                service('form.factory'),
                service('vivace.admin.builder.filter.factory'),
                service('vivace.admin.guesser.orm_datagrid_chain'),
                param('form.type_extension.csrf.enabled'),
            ])

        ->set('vivace.admin.guesser.orm_datagrid', FilterTypeGuesser::class)
            ->tag('vivace.admin.guesser.orm_datagrid')

        ->set('vivace.admin.guesser.orm_datagrid_chain', TypeGuesserChain::class)
            ->args([
                abstract_arg('guessers'),
            ])

        ->set('vivace.admin.data_source.orm', DataSource::class)

        ->set('vivace.admin.field_description_factory.orm', FieldDescriptionFactory::class)
            ->args([
                service('doctrine'),
            ]);
};
