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

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Vivace\AdminBundle\Tests\App\Admin\AdminAsParameterAdmin;

final class InvokableController
{
    public function __invoke(AdminAsParameterAdmin $admin): Response
    {
        if ('invokable' !== $admin->getUniqId()) {
            throw new BadRequestHttpException();
        }

        return new Response();
    }
}
