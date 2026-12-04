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

namespace Vivace\BlockBundle\Block\Service;

use Symfony\Component\HttpFoundation\Response;
use Vivace\BlockBundle\Block\BlockContextInterface;

final class EmptyBlockService extends AbstractBlockService
{
    public function execute(BlockContextInterface $blockContext, ?Response $response = null): Response
    {
        return new Response();
    }
}
