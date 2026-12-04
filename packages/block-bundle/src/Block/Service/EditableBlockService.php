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

use Vivace\BlockBundle\Form\Mapper\FormMapper;
use Vivace\BlockBundle\Meta\MetadataInterface;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\Form\Validator\ErrorElement;

/**
 * @author Christian Gripp <mail@core23.de>
 */
interface EditableBlockService
{
    public function configureEditForm(FormMapper $form, BlockInterface $block): void;

    public function configureCreateForm(FormMapper $form, BlockInterface $block): void;

    public function validate(ErrorElement $errorElement, BlockInterface $block): void;

    public function getMetadata(): MetadataInterface;
}
