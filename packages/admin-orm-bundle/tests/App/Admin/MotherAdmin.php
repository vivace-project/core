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

use Symfony\Component\Validator\Constraints as Assert;
use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Datagrid\ListMapper;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminORMBundle\Tests\App\Entity\Mother;
use Vivace\Form\Type\CollectionType;

/**
 * @phpstan-extends AbstractAdmin<Mother>
 */
final class MotherAdmin extends AbstractAdmin
{
    protected function configureListFields(ListMapper $list): void
    {
        $list->addIdentifier('id');
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form->add('children', CollectionType::class, [
            'by_reference' => false,
            'constraints' => [
                new Assert\Valid(),
            ],
        ], [
            'edit' => 'inline',
            'inline' => 'table',
        ]);
    }
}
