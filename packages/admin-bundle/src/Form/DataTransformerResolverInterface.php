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

namespace Vivace\AdminBundle\Form;

use Symfony\Component\Form\DataTransformerInterface;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
use Vivace\AdminBundle\Model\ModelManagerInterface;

/**
 * @author Peter Gribanov <info@peter-gribanov.ru>
 */
interface DataTransformerResolverInterface
{
    /**
     * @phpstan-param DataTransformerInterface<mixed, mixed> $dataTransformer
     * @psalm-param DataTransformerInterface $dataTransformer
     */
    public function addCustomGlobalTransformer(string $fieldType, DataTransformerInterface $dataTransformer): void;

    /**
     * @param ModelManagerInterface<object> $modelManager
     *
     * @phpstan-return DataTransformerInterface<mixed, mixed>|null
     * @psalm-return DataTransformerInterface|null
     */
    public function resolve(
        FieldDescriptionInterface $fieldDescription,
        ModelManagerInterface $modelManager,
    ): ?DataTransformerInterface;
}
