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
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vivace\BlockBundle\Block\BlockContextInterface;
use Vivace\BlockBundle\Model\BlockInterface;

/**
 * @author Christian Gripp <mail@core23.de>
 */
interface BlockServiceInterface
{
    public function execute(BlockContextInterface $blockContext, ?Response $response = null): Response;

    public function load(BlockInterface $block): void;

    /**
     * @return array<string, mixed>
     */
    public function getCacheKeys(BlockInterface $block): array;

    /**
     * Define the default options for the block.
     */
    public function configureSettings(OptionsResolver $resolver): void;
}
