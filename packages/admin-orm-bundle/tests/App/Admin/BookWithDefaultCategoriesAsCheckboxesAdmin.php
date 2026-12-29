<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Vivace\AdminORMBundle\Tests\App\Admin;

use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Datagrid\DatagridMapper;
use Vivace\AdminBundle\Datagrid\ListMapper;
use Vivace\AdminORMBundle\Tests\App\Entity\Book;

/**
 * The books with a multiple filter of their categories that has a default value, with the choices as checkboxes.
 *
 * @phpstan-extends AbstractAdmin<Book>
 */
final class BookWithDefaultCategoriesAsCheckboxesAdmin extends AbstractAdmin
{
    protected function generateBaseRouteName(bool $isChildAdmin = false): string
    {
        return 'book_with_default_categories_as_checkboxes';
    }

    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'book-with-default-categories-as-checkboxes';
    }

    protected function configureDefaultFilterValues(array &$filterValues): void
    {
        $filterValues['categories'] = ['value' => ['category_dystopian']];
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list->addIdentifier('name');
    }

    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter->add('categories', null, [
            'field_options' => ['multiple' => true, 'expanded' => true],
        ]);
    }
}
