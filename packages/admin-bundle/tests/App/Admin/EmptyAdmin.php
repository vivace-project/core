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
use Vivace\AdminBundle\Datagrid\ListMapper;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Show\ShowMapper;

/**
 * @phpstan-extends AbstractAdmin<object>
 */
final class EmptyAdmin extends AbstractAdmin
{
    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'empty';
    }

    protected function generateBaseRouteName(bool $isChildAdmin = false): string
    {
        return 'admin_empty';
    }

    protected function configureListFields(ListMapper $list): void
    {
        // Empty
    }

    protected function configureFormFields(FormMapper $form): void
    {
        // Empty
    }

    protected function configureShowFields(ShowMapper $show): void
    {
        // Empty
    }
}
