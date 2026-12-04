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
use Vivace\AdminBundle\Tests\App\Model\Bar;

/**
 * @phpstan-extends AbstractAdmin<Bar>
 */
final class BarAdmin extends AbstractAdmin
{
    protected function createNewInstance(): object
    {
        return new Bar('test_id');
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list->add('id');
    }

    protected function configureFormFields(FormMapper $form): void
    {
    }

    protected function configureShowFields(ShowMapper $show): void
    {
        $show->add('id');
    }
}
