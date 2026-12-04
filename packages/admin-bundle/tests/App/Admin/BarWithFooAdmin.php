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

namespace Vivace\AdminBundle\Tests\App\Admin;

use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Form\Type\ModelListType;
use Vivace\AdminBundle\Route\RouteCollectionInterface;
use Vivace\AdminBundle\Tests\App\Model\Bar;
use Vivace\AdminBundle\Tests\App\Model\Foo;

/**
 * A second admin for bars that shows the foo of a bar as model list field. It is only registered in
 * the "role_security" environment.
 *
 * @phpstan-extends AbstractAdmin<Bar>
 */
final class BarWithFooAdmin extends AbstractAdmin
{
    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'tests/app/bar-with-foo';
    }

    protected function generateBaseRouteName(bool $isChildAdmin = false): string
    {
        return 'admin_tests_app_bar_with_foo';
    }

    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection->clearExcept(['edit']);
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form->add('foo', ModelListType::class, ['class' => Foo::class], ['admin_code' => 'vivace_foo_admin']);
    }
}
