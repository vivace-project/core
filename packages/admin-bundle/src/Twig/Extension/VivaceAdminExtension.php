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

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Twig\VivaceAdminRuntime;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */
final class VivaceAdminExtension extends AbstractExtension
{
    /**
     * NEXT_MAJOR: Remove this constructor.
     *
     * @internal This class should only be used through Twig
     */
    public function __construct(
        private VivaceAdminRuntime $vivaceAdminRuntime,
    ) {
    }

    /**
     * @return TwigFilter[]
     */
    public function getFilters(): array
    {
        return [
            new TwigFilter(
                'vivace_urlsafeid',
                [VivaceAdminRuntime::class, 'getUrlSafeIdentifier']
            ),
        ];
    }

    public function getName(): string
    {
        return 'vivace_admin';
    }

    /**
     * NEXT_MAJOR: Remove this method.
     *
     * @deprecated since vivace-project/admin-bundle version 1.0 use VivaceAdminRuntime::getUrlSafeIdentifier() instead
     *
     * Get the identifiers as a string that is safe to use in a url.
     *
     * @return string|null representation of the id that is safe to use in a url
     *
     * @phpstan-template T of object
     * @phpstan-param T $model
     * @phpstan-param AdminInterface<T>|null $admin
     */
    public function getUrlSafeIdentifier(object $model, ?AdminInterface $admin = null): ?string
    {
        @trigger_error(\sprintf(
            'The method "%s()" is deprecated since vivace-project/admin-bundle 1.0 and will be removed in 2.0.'
            .'  Use "%s::%s()" instead.',
            __METHOD__,
            VivaceAdminRuntime::class,
            __FUNCTION__
        ), \E_USER_DEPRECATED);

        return $this->vivaceAdminRuntime->getUrlSafeIdentifier($model, $admin);
    }
}
