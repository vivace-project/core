<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Vivace\AdminORMBundle\Tests\App\Admin;

use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Form\Type\CollectionType;
use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;
use Vivace\AdminORMBundle\Tests\App\Entity\Mother;

/**
 * The widgets whose behaviour lives in the browser: the children as an autocomplete with the modal to create one, a
 * sortable choice of integers and a collection whose keys have a gap. The last two are not mapped.
 *
 * @phpstan-extends AbstractAdmin<Mother>
 */
final class MotherWithWidgetsAdmin extends AbstractAdmin
{
    protected function generateBaseRouteName(bool $isChildAdmin = false): string
    {
        return 'mother_with_widgets';
    }

    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'mother-with-widgets';
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('children', ModelAutocompleteType::class, [
                'property' => 'name',
                'multiple' => true,
                'by_reference' => false,
            ])
            ->add('numbers', ChoiceType::class, [
                'mapped' => false,
                'multiple' => true,
                'sortable' => true,
                'choices' => ['One' => 1, 'Two' => 2, 'Three' => 3],
                'data' => [3, 1],
            ])
            ->add('names', CollectionType::class, [
                'mapped' => false,
                'entry_type' => TextType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'data' => [0 => 'First', 2 => 'Third'],
            ]);
    }
}
