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

namespace Vivace\AdminBundle\Tests\Fixtures\Admin;

use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Datagrid\DatagridMapper;
use Vivace\AdminBundle\Datagrid\ListMapper;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Show\ShowMapper;

/**
 * @phpstan-extends AbstractAdmin<object>
 */
final class ModelAdmin extends AbstractAdmin
{
    /**
     * @param DatagridMapper<object> $filter
     */
    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter
            ->add('foo')
            ->add('bar')
            ->add('baz');
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('foo')
            ->add('bar')
            ->add('baz')
            ->add(ListMapper::NAME_ACTIONS, null, [
                'actions' => [
                    'show' => [],
                    'edit' => [],
                    'delete' => [],
                ],
            ]);
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('foo')
            ->add('bar')
            ->add('baz');
    }

    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            ->add('foo')
            ->add('bar')
            ->add('baz');
    }
}
