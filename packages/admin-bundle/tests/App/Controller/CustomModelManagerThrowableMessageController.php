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

namespace Vivace\AdminBundle\Tests\App\Controller;

use Vivace\AdminBundle\Controller\CRUDController;
use Vivace\AdminBundle\Exception\ModelManagerThrowable;

/**
 * @phpstan-extends CRUDController<object>
 */
final class CustomModelManagerThrowableMessageController extends CRUDController
{
    public const ERROR_MESSAGE = 'message from model manager throwable';

    /**
     * @phpstan-throws void
     */
    protected function handleModelManagerThrowable(ModelManagerThrowable $exception): string
    {
        return self::ERROR_MESSAGE;
    }
}
