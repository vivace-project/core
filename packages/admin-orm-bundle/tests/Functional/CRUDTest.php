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

namespace Vivace\AdminORMBundle\Tests\Functional;

use Doctrine\Bundle\DoctrineBundle\Registry;
use Symfony\Component\HttpFoundation\Request;
use Vivace\AdminORMBundle\Tests\App\Entity\Category;

final class CRUDTest extends BaseFunctionalTestCase
{
    public function testList(): void
    {
        $this->client->request(Request::METHOD_GET, '/admin/tests/app/category/list');

        self::assertSelectorTextContains('.vivace-ba-list-field-string[objectid="category_novel"] .vivace-link-identifier', 'Novel');
    }

    public function testShow(): void
    {
        $this->client->request(Request::METHOD_GET, '/admin/tests/app/category/category_novel/show');

        self::assertSelectorTextContains('.vivace-ba-view-container', 'category_novel');
    }

    public function testCreate(): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/admin/tests/app/category/create');

        $attributeId = $crawler->filter('.category_id')->attr('name');
        static::assertNotNull($attributeId);
        $attributeName = $crawler->filter('.category_name')->attr('name');
        static::assertNotNull($attributeName);

        $this->client->submitForm('Create and return to list', [
            $attributeId => 'new id',
            $attributeName => 'new name',
        ]);

        self::assertSelectorTextContains('.alert-success', '"new name" has been successfully created.');
    }

    public function testEdit(): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/admin/tests/app/category/category_novel/edit');

        $attributeName = $crawler->filter('.category_name')->attr('name');
        static::assertNotNull($attributeName);

        $this->client->submitForm('Update and close', [
            $attributeName => 'edited name',
        ]);

        self::assertSelectorTextContains('.alert-success', '"edited name" has been successfully updated.');
    }

    public function testDelete(): void
    {
        $doctrine = static::bootKernel()->getContainer()->get('doctrine');
        static::assertInstanceOf(Registry::class, $doctrine);
        $entityManager = $doctrine->getManager();

        $entityManager->persist(new Category('category_to_remove', 'name'));
        $entityManager->flush();

        $this->client->request(Request::METHOD_GET, '/admin/tests/app/category/category_to_remove/delete');

        $this->client->submitForm('Yes, delete');

        self::assertSelectorNotExists('.vivace-ba-list-field-text[objectid="category_to_remove"] .vivace-link-identifier');
    }
}
