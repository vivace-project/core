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

use Vivace\AdminBundle\Admin\AbstractAdmin;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;
use Vivace\AdminORMBundle\Tests\App\Entity\Book;

/**
 * @phpstan-extends AbstractAdmin<Book>
 */
final class BookWithAuthorAutocompleteAdmin extends AbstractAdmin
{
    protected function generateBaseRouteName(bool $isChildAdmin = false): string
    {
        return 'book_with_author_autocomplete';
    }

    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'book-with-author-autocomplete';
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->add('author', ModelAutocompleteType::class, [
                'required' => false,
                'property' => ['name'],
                'minimum_input_length' => 0,
            ]);
    }
}
