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

namespace Vivace\AdminBundle\Builder;

use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

/**
 * @author Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * NEXT_MAJOR: Remove this interface
 *
 * @deprecated since vivace-project/admin-bundle version 1.0 and will be removed in 2.0.
 */
interface BuilderInterface
{
    /**
     * Adds missing information to the given field description and the given admin.
     *
     * @param FieldDescriptionInterface $fieldDescription will be modified
     */
    public function fixFieldDescription(FieldDescriptionInterface $fieldDescription): void;
}
