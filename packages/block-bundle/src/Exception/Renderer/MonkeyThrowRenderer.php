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
use Vivace\BlockBundle\Model\BlockInterface;

/**
 * This renderer re-throws the exception and lets the framework handle the exception.
 *
 * @author Olivier Paradis <paradis.olivier@gmail.com>
 */
final class MonkeyThrowRenderer implements RendererInterface
{
    public function render(\Exception $exception, BlockInterface $block, ?Response $response = null): Response
    {
        throw $exception;
    }
}
