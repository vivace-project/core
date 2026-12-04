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
 * Interface for exception renderer.
 *
 * @author Olivier Paradis <paradis.olivier@gmail.com>
 */
interface RendererInterface
{
    /**
     * Renders an exception into an HTTP response.
     *
     * @param \Exception     $exception Exception provoked
     * @param BlockInterface $block     Block that provoked the exception
     * @param Response       $response  Response to alter
     */
    public function render(\Exception $exception, BlockInterface $block, ?Response $response = null): Response;
}
