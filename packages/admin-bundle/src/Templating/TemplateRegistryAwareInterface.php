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

namespace Vivace\AdminBundle\Templating;

/**
 * @author Wojciech Błoszyk <wbloszyk@gmail.com>
 */
interface TemplateRegistryAwareInterface
{
    public function getTemplateRegistry(): TemplateRegistryInterface;

    public function hasTemplateRegistry(): bool;

    public function setTemplateRegistry(TemplateRegistryInterface $templateRegistry): void;
}
