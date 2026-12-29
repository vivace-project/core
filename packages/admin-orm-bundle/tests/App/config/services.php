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

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Vivace\AdminBundle\Datagrid\Pager;
use Vivace\AdminORMBundle\Tests\App\Admin\AuthorAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\AuthorWithSimplePagerAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\BookAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\BookWithAuthorAutocompleteAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\BookWithDefaultCategoriesAsCheckboxesAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\BookWithDefaultCategoriesAsSelectAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\CarAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\CategoryAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\ChildAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\ItemAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\MotherAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\MotherWithWidgetsAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\SubAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\UlidChildEntityAdmin;
use Vivace\AdminORMBundle\Tests\App\Admin\UuidEntityAdmin;
use Vivace\AdminORMBundle\Tests\App\Entity\Author;
use Vivace\AdminORMBundle\Tests\App\Entity\Book;
use Vivace\AdminORMBundle\Tests\App\Entity\Car;
use Vivace\AdminORMBundle\Tests\App\Entity\Category;
use Vivace\AdminORMBundle\Tests\App\Entity\Child;
use Vivace\AdminORMBundle\Tests\App\Entity\Item;
use Vivace\AdminORMBundle\Tests\App\Entity\Mother;
use Vivace\AdminORMBundle\Tests\App\Entity\Sub;
use Vivace\AdminORMBundle\Tests\App\Entity\UlidChildEntity;
use Vivace\AdminORMBundle\Tests\App\Entity\UuidEntity;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->load('Vivace\\AdminORMBundle\\Tests\\App\\DataFixtures\\', dirname(__DIR__).'/DataFixtures')

        ->set(CategoryAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Category::class,
                'label' => 'Category',
            ])

        ->set(BookAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Book::class,
                'label' => 'Book',
                'default' => true,
            ])

        ->set(BookWithAuthorAutocompleteAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Book::class,
                'label' => 'Book with Author autocomplete',
            ])

        ->set(BookWithDefaultCategoriesAsSelectAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Book::class,
                'label' => 'Book with default categories as select',
            ])

        ->set(BookWithDefaultCategoriesAsCheckboxesAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Book::class,
                'label' => 'Book with default categories as checkboxes',
            ])

        ->set(AuthorAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Author::class,
                'label' => 'Author',
                'default' => true,
            ])
            ->call('setTemplate', ['outer_list_rows_list', 'author/list_outer_list_rows_list.html.twig'])

        ->set(AuthorWithSimplePagerAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Author::class,
                'label' => 'Author with Simple Pager',
                'pager_type' => Pager::TYPE_SIMPLE,
            ])
            ->call('setTemplate', ['outer_list_rows_list', 'author/list_outer_list_rows_list.html.twig'])

        ->set(CarAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Car::class,
                'label' => 'Car',
            ])

        ->set(ItemAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Item::class,
                'label' => 'Command item',
            ])

        ->set(SubAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Sub::class,
                'label' => 'Inheritance',
            ])

        ->set(MotherAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Mother::class,
                'label' => 'Mother',
            ])

        ->set(MotherWithWidgetsAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Mother::class,
                'label' => 'Mother with widgets',
            ])

        ->set(ChildAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => Child::class,
                'label' => 'Child',
            ])

        ->set(UuidEntityAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => UuidEntity::class,
                'label' => 'UuidEntity',
            ])

        ->set(UlidChildEntityAdmin::class)
            ->tag('vivace.admin', [
                'manager_type' => 'orm',
                'model_class' => UlidChildEntity::class,
                'label' => 'UlidChildEntity',
            ]);
};
