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

namespace Vivace\Twig\Extension;

use Vivace\Twig\FlashMessage\FlashManagerInterface;

/**
 * This is the Vivace flash message Twig runtime.
 *
 * @author Vincent Composieux <composieux@ekino.com>
 * @author Titouan Galopin <galopintitouan@gmail.com>
 */
final class FlashMessageRuntime
{
    public function __construct(private FlashManagerInterface $flashManager)
    {
    }

    /**
     * Returns flash messages handled by Vivace flash manager.
     *
     * @return string[]
     */
    public function getFlashMessages(string $type): array
    {
        return $this->flashManager->get($type);
    }

    /**
     * Returns Vivace flash messages types handled by Vivace flash manager.
     *
     * @return string[]
     */
    public function getFlashMessagesTypes(): array
    {
        return $this->flashManager->getHandledTypes();
    }

    /**
     * Returns Vivace flash message css class.
     */
    public function getFlashMessagesClass(string $type, string $default = ''): string
    {
        return $this->flashManager->getRenderedHtmlClassAttribute($type, $default);
    }
}
