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
use Vivace\Twig\TokenParser\TemplateBoxTokenParser;

final class TemplateExtension extends AbstractExtension
{
    /**
     * @param bool $debug Is Symfony debug enabled?
     */
    public function __construct(private bool $debug)
    {
    }

    public function getTokenParsers(): array
    {
        return [
            new TemplateBoxTokenParser($this->debug),
        ];
    }

    public function getName(): string
    {
        return 'vivace_twig_template';
    }
}
