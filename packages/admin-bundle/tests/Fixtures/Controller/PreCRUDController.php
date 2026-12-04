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

namespace Vivace\AdminBundle\Tests\Fixtures\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Vivace\AdminBundle\Controller\CRUDController;
use Vivace\AdminBundle\Tests\Fixtures\Entity\Entity;

/**
 * @author Andrej Hudec <pulzarraider@gmail.com>
 *
 * @see ConfigureCRUDControllerListener
 *
 * @phpstan-extends CRUDController<Entity>
 */
final class PreCRUDController extends CRUDController
{
    protected function preCreate(Request $request, object $object): Response
    {
        return new Response(\sprintf('preCreate called: %s', $object->getId()));
    }

    protected function preEdit(Request $request, object $object): Response
    {
        return new Response(\sprintf('preEdit called: %s', $object->getId()));
    }

    protected function preDelete(Request $request, object $object): Response
    {
        return new Response(\sprintf('preDelete called: %s', $object->getId()));
    }

    protected function preShow(Request $request, object $object): Response
    {
        return new Response(\sprintf('preShow called: %s', $object->getId()));
    }

    protected function preList(Request $request): Response
    {
        return new Response('preList called');
    }
}
