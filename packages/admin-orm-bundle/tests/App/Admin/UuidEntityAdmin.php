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

namespace Vivace\AdminORMBundle\Tests\App\Admin;

use Symfony\Component\Uid\Uuid;
use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Datagrid\DatagridMapper;
use Vivace\AdminBundle\Datagrid\ListMapper;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Show\ShowMapper;
use Vivace\AdminORMBundle\Tests\App\Entity\Car;
use Vivace\AdminORMBundle\Tests\App\Entity\UuidEntity;

/**
 * @phpstan-extends AbstractAdmin<UuidEntity>
 */
final class UuidEntityAdmin extends AbstractAdmin
{
    protected function createNewInstance(): UuidEntity
    {
        return new UuidEntity(Uuid::v4());
    }

    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter
            ->add('id')
            ->add('name')
            ->add('child', null, [
                'field_options' => ['multiple' => true],
            ])
            ->add('car', null, [
                'field_options' => ['choice_value' => static fn (?Car $choice): ?string => null !== $choice ? $choice->getName().'~'.$choice->getYear() : null,
                ],
            ]);
    }

    protected function configureShowFields(ShowMapper $show): void
    {
        $show
            ->add('id')
            ->add('name')
            ->add('child')
            ->add('car');
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->addIdentifier('id')
            ->add('name')
            ->add('child')
            ->add('car');
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('name')
            ->add('child')
            ->add('car');
    }
}
