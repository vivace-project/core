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

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Datagrid\ListMapper;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Show\ShowMapper;
use Vivace\AdminBundle\Tests\App\Model\Translated;

/**
 * @phpstan-extends AbstractAdmin<Translated>
 */
final class TranslatedAdmin extends AbstractAdmin
{
    protected function createNewInstance(): object
    {
        return new Translated();
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list->add('name_list', FieldDescriptionInterface::TYPE_STRING);
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('name_form', TextType::class, ['help' => 'Help me!'])
            ->ifTrue($this->getSubject()->isPublished)
                ->add('datePublished')
            ->ifEnd();
    }

    protected function configureShowFields(ShowMapper $show): void
    {
        $show->add('name_show', FieldDescriptionInterface::TYPE_STRING);
    }
}
