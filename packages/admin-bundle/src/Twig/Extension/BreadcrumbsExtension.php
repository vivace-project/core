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

namespace Vivace\AdminBundle\Twig\Extension;

use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Twig\BreadcrumbsRuntime;

final class BreadcrumbsExtension extends AbstractExtension
{
    /**
     * NEXT_MAJOR: Remove this constructor.
     *
     * @internal This class should only be used through Twig
     */
    public function __construct(
        private BreadcrumbsRuntime $breadcrumbsRuntime,
    ) {
    }

    /**
     * @return TwigFunction[]
     */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('render_breadcrumbs', [BreadcrumbsRuntime::class, 'renderBreadcrumbs'], [
                'is_safe' => ['html'],
                'needs_environment' => true,
            ]),
            new TwigFunction('render_breadcrumbs_for_title', [BreadcrumbsRuntime::class, 'renderBreadcrumbsForTitle'], [
                'is_safe' => ['html'],
                'needs_environment' => true,
            ]),
        ];
    }

    /**
     * NEXT_MAJOR: Remove this method.
     *
     * @deprecated since vivace-project/admin-bundle version 1.0 use BreadcrumbsRuntime::renderBreadcrumbs() instead
     *
     * @param AdminInterface<object> $admin
     *
     * @phpstan-template T of object
     * @phpstan-param AdminInterface<T> $admin
     */
    public function renderBreadcrumbs(
        Environment $environment,
        AdminInterface $admin,
        string $action,
    ): string {
        @trigger_error(\sprintf(
            'The method "%s()" is deprecated since vivace-project/admin-bundle 1.0 and will be removed in 2.0.'
            .' Use "%s::%s()" instead.',
            __METHOD__,
            BreadcrumbsRuntime::class,
            __FUNCTION__
        ), \E_USER_DEPRECATED);

        return $this->breadcrumbsRuntime->renderBreadcrumbs($environment, $admin, $action);
    }

    /**
     * NEXT_MAJOR: Remove this method.
     *
     * @deprecated since vivace-project/admin-bundle version 1.0 use BreadcrumbsRuntime::renderBreadcrumbsForTitle() instead
     *
     * @param AdminInterface<object> $admin
     *
     * @phpstan-template T of object
     * @phpstan-param AdminInterface<T> $admin
     */
    public function renderBreadcrumbsForTitle(
        Environment $environment,
        AdminInterface $admin,
        string $action,
    ): string {
        @trigger_error(\sprintf(
            'The method "%s()" is deprecated since vivace-project/admin-bundle 1.0 and will be removed in 2.0.'
            .'  Use "%s::%s()" instead.',
            __METHOD__,
            BreadcrumbsRuntime::class,
            __FUNCTION__
        ), \E_USER_DEPRECATED);

        return $this->breadcrumbsRuntime->renderBreadcrumbsForTitle($environment, $admin, $action);
    }
}
