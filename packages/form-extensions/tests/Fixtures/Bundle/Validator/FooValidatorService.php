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

namespace Vivace\Form\Tests\Fixtures\Bundle\Validator;

use Symfony\Component\Validator\Exception\ValidatorException;
use Vivace\Form\Validator\ErrorElement;

/**
 * Validator service to create exception for test.
 *
 * @author Ahmet Akbana <ahmetakbana@gmail.com>
 */
final class FooValidatorService
{
    /**
     * @throws ValidatorException
     */
    public function fooValidatorMethod(ErrorElement $errorElement, string $value): never
    {
        throw new ValidatorException($errorElement->getSubject().' is equal to '.$value);
    }
}
