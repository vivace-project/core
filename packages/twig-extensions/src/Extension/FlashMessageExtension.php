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

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * This is the Vivace flash message Twig extension.
 *
 * @author Vincent Composieux <composieux@ekino.com>
 * @author Titouan Galopin <galopintitouan@gmail.com>
 */
final class FlashMessageExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('vivace_flashmessages_get', [FlashMessageRuntime::class, 'getFlashMessages']),
            new TwigFunction('vivace_flashmessages_types', [FlashMessageRuntime::class, 'getFlashMessagesTypes']),
            new TwigFunction('vivace_flashmessages_class', [FlashMessageRuntime::class, 'getFlashMessagesClass']),
        ];
    }

    public function getName(): string
    {
        return 'vivace_twig_flashmessage';
    }
}
