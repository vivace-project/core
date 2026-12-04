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

namespace Vivace\AdminBundle\Action;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\BCLayer\BCHelper;
use Vivace\AdminBundle\Templating\TemplateRegistryInterface;

final class SearchAction
{
    public function __construct(
        private Pool $pool,
        private TemplateRegistryInterface $templateRegistry,
        private Environment $twig,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        return new Response($this->twig->render($this->templateRegistry->getTemplate('search'), [
            'base_template' => $request->isXmlHttpRequest() ?
                $this->templateRegistry->getTemplate('ajax') :
                $this->templateRegistry->getTemplate('layout'),
            'query' => BCHelper::getFromRequest($request, 'q', ''),
            'groups' => $this->pool->getDashboardGroups(),
        ]));
    }
}
