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

use Psr\Container\ContainerInterface;
use Symfony\Component\Asset\PathPackage;
use Vivace\AdminBundle\Admin\AdminHelper;
use Vivace\AdminBundle\Admin\BreadcrumbsBuilder;
use Vivace\AdminBundle\Admin\BreadcrumbsBuilderInterface;
use Vivace\AdminBundle\Admin\Extension\LockExtension;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\ArgumentResolver\AdminValueResolver;
use Vivace\AdminBundle\ArgumentResolver\ProxyQueryResolver;
use Vivace\AdminBundle\Asset\LastModifiedVersionStrategy;
use Vivace\AdminBundle\Controller\CRUDController;
use Vivace\AdminBundle\Event\AdminEventExtension;
use Vivace\AdminBundle\Filter\FilterFactory;
use Vivace\AdminBundle\Filter\FilterFactoryInterface;
use Vivace\AdminBundle\Filter\Persister\FilterPersisterInterface;
use Vivace\AdminBundle\Filter\Persister\SessionFilterPersister;
use Vivace\AdminBundle\Model\AuditManager;
use Vivace\AdminBundle\Model\AuditManagerInterface;
use Vivace\AdminBundle\Request\AdminFetcher;
use Vivace\AdminBundle\Request\AdminFetcherInterface;
use Vivace\AdminBundle\Route\AdminPoolLoader;
use Vivace\AdminBundle\Search\SearchHandler;
use Vivace\AdminBundle\Search\SearchHandlerInterface;
use Vivace\AdminBundle\Templating\TemplateRegistry;
use Vivace\AdminBundle\Translator\BCLabelTranslatorStrategy;
use Vivace\AdminBundle\Translator\Extractor\AdminExtractor;
use Vivace\AdminBundle\Translator\FormLabelTranslatorStrategy;
use Vivace\AdminBundle\Translator\LabelTranslatorStrategyInterface;
use Vivace\AdminBundle\Translator\NativeLabelTranslatorStrategy;
use Vivace\AdminBundle\Translator\NoopLabelTranslatorStrategy;
use Vivace\AdminBundle\Translator\UnderscoreLabelTranslatorStrategy;
use Vivace\AdminBundle\VivaceConfiguration;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->parameters()

        ->set('vivace.admin.assets.public_dir', '/public')
        ->set('vivace.admin.assets.base_path', '/');

    $containerConfigurator->services()

        ->set('vivace.admin.assets.version_strategy', LastModifiedVersionStrategy::class)
            ->args([
                param('kernel.project_dir'),
                param('vivace.admin.assets.public_dir'),
            ])

        ->set('vivace.admin.assets.package', PathPackage::class)
            ->tag('assets.package', ['package' => 'vivace_admin'])
            ->args([
                param('vivace.admin.assets.base_path'),
                service('vivace.admin.assets.version_strategy'),
                service('assets.context'),
            ])

        ->set('vivace.admin.pool', Pool::class)
            ->args([
                abstract_arg('admin service locator'),
                abstract_arg('admin service ids'),
                abstract_arg('admin service groups'),
                abstract_arg('admin service clasess'),
            ])

        ->alias(Pool::class, 'vivace.admin.pool')

        ->set('vivace.admin.configuration', VivaceConfiguration::class)
            ->args([
                abstract_arg('title'),
                abstract_arg('logo'),
                abstract_arg('options'),
            ])

        ->set('vivace.admin.route_loader', AdminPoolLoader::class)
            ->tag('routing.loader')
            ->args([
                service('vivace.admin.pool'),
            ])

        // @phpstan-ignore-next-line classConstant.internalClass
        ->set('vivace.admin.helper', AdminHelper::class)
            ->args([
                service('property_accessor'),
            ])

        ->set('vivace.admin.builder.filter.factory', FilterFactory::class)
            ->args([
                abstract_arg('service locator'),
            ])

        ->alias(FilterFactoryInterface::class, 'vivace.admin.builder.filter.factory')

        ->set('vivace.admin.breadcrumbs_builder', BreadcrumbsBuilder::class)
            ->args([
                param('vivace.admin.configuration.breadcrumbs'),
            ])

        ->alias(BreadcrumbsBuilderInterface::class, 'vivace.admin.breadcrumbs_builder')

        // Services used to format the label, default is vivace.admin.label.strategy.noop

        // NEXT_MAJOR: Remove this line.
        ->set('vivace.admin.label.strategy.bc', BCLabelTranslatorStrategy::class)

        ->set('vivace.admin.label.strategy.native', NativeLabelTranslatorStrategy::class)

        ->alias(LabelTranslatorStrategyInterface::class, 'vivace.admin.label.strategy.native')

        ->set('vivace.admin.label.strategy.noop', NoopLabelTranslatorStrategy::class)

        ->set('vivace.admin.label.strategy.underscore', UnderscoreLabelTranslatorStrategy::class)

        ->set('vivace.admin.label.strategy.form_component', FormLabelTranslatorStrategy::class)

        // @phpstan-ignore-next-line classConstant.internalClass
        ->set('vivace.admin.translation_extractor', AdminExtractor::class)
            ->tag('translation.extractor', [
                'alias' => 'vivace_admin',
            ])
            ->args([
                service('vivace.admin.pool'),
                service('vivace.admin.breadcrumbs_builder'),
            ])

        ->set('vivace.admin.audit.manager', AuditManager::class)
            ->args([
                abstract_arg('service locator'),
            ])

        ->alias(AuditManagerInterface::class, 'vivace.admin.audit.manager')

        ->set('vivace.admin.search.handler', SearchHandler::class)

        ->alias(SearchHandlerInterface::class, 'vivace.admin.search.handler')

        ->set('vivace.admin.controller.crud', CRUDController::class)
            ->public()
            ->tag('container.service_subscriber')
            ->call('setContainer', [service(ContainerInterface::class)])

        ->set('vivace.admin.event.extension', AdminEventExtension::class)
            ->tag('vivace.admin.extension', ['global' => true])
            ->args([
                service('event_dispatcher'),
            ])

        ->set('vivace.admin.lock.extension', LockExtension::class)
            ->tag('vivace.admin.extension', ['global' => true])

        ->set('vivace.admin.filter_persister.session', SessionFilterPersister::class)
            ->args([
                service('request_stack'),
            ])

        ->alias(FilterPersisterInterface::class, 'vivace.admin.filter_persister.session')

        ->set('vivace.admin.global_template_registry', TemplateRegistry::class)
            ->args([
                param('vivace.admin.configuration.templates'),
            ])

        ->set('vivace.admin.request.fetcher', AdminFetcher::class)
            ->args([
                service('vivace.admin.pool'),
            ])

        ->alias(AdminFetcherInterface::class, 'vivace.admin.request.fetcher')

        ->set('vivace.admin.argument_resolver.admin', AdminValueResolver::class)
            ->args([
                service('vivace.admin.request.fetcher'),
            ])
            ->tag('controller.argument_value_resolver')

        ->set('vivace.admin.argument_resolver.proxy_query', ProxyQueryResolver::class)
            ->tag('controller.argument_value_resolver');
};
