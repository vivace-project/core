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

namespace Vivace\Twig\FlashMessage;

interface FlashManagerInterface
{
    /**
     * Tells if class may handle $type for Vivace flash message type.
     */
    public function handlesType(string $type): bool;

    /**
     * Returns the Vivace flash message CSS class.
     */
    public function getRenderedHtmlClassAttribute(string $type, string $default = ''): string;

    /**
     * Returns Vivace flash message types.
     *
     * @return array<string, array<string>>
     */
    public function getTypes(): array;

    /**
     * Returns flash messages for correct type.
     *
     * @return string[]
     */
    public function get(string $type): array;

    /**
     * Gets handled Vivace flash message types.
     *
     * @return string[]
     */
    public function getHandledTypes(): array;

    /**
     * Add flash message.
     */
    public function addFlash(string $type, string $message): void;
}
