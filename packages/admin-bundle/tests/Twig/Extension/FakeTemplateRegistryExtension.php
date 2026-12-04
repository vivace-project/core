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

namespace Vivace\AdminBundle\Tests\Twig\Extension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class FakeTemplateRegistryExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('get_admin_template', $this->getAdminTemplate(...)),
        ];
    }

    public function getAdminTemplate(string $name, string $adminCode): string
    {
        $templates = [
            'base_list_field' => '@VivaceAdmin/CRUD/base_list_field.html.twig',
        ];

        if (isset($templates[$name])) {
            return $templates[$name];
        }

        throw new \Exception(\sprintf(
            'Template "%s" of Admin "%s" not found in FakeTemplateRegistry',
            $name,
            $adminCode
        ));
    }
}
