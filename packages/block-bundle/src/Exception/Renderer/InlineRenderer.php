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

namespace Vivace\BlockBundle\Exception\Renderer;

use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
use Vivace\BlockBundle\Model\BlockInterface;

/**
 * This renderer uses a template to display an error message at the block position.
 *
 * @author Olivier Paradis <paradis.olivier@gmail.com>
 */
final class InlineRenderer implements RendererInterface
{
    /**
     * @param bool $debug Whether the exception message may be shown. Exception messages often contain
     *                    internal details (SQL, file paths, ...) and should not be shown in production.
     */
    public function __construct(
        private Environment $twig,
        private string $template,
        private bool $debug = true,
    ) {
    }

    public function render(\Exception $exception, BlockInterface $block, ?Response $response = null): Response
    {
        $parameters = [
            'exception' => $exception,
            'block' => $block,
            'debug' => $this->debug,
        ];

        $content = $this->twig->render($this->template, $parameters);

        $response ??= new Response();
        $response->setContent($content);

        return $response;
    }
}
