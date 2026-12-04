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

namespace Vivace\BlockBundle\Twig\Extension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Vivace\BlockBundle\Templating\Helper\BlockHelper;

final class BlockExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction(
                'vivace_block_exists',
                [BlockHelper::class, 'exists']
            ),
            new TwigFunction(
                'vivace_block_render',
                [BlockHelper::class, 'render'],
                ['is_safe' => ['html']]
            ),
            new TwigFunction(
                'vivace_block_render_event',
                [BlockHelper::class, 'renderEvent'],
                ['is_safe' => ['html']]
            ),
            new TwigFunction(
                'vivace_block_include_javascripts',
                [BlockHelper::class, 'includeJavascripts'],
                ['is_safe' => ['html']]
            ),
            new TwigFunction(
                'vivace_block_include_stylesheets',
                [BlockHelper::class, 'includeStylesheets'],
                ['is_safe' => ['html']]
            ),
        ];
    }
}
