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

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Panther\DomCrawler\Crawler;

final class CollectionTypeTest extends BasePantherTestCase
{
    public function testRemoveCollectionItemWithoutValidation(): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/admin/tests/app/mother/1/edit?uniqid=mother');

        $form = $crawler->selectButton('Update')->form();
        $form['mother[children][0][name]'] = '';

        $crawler->filter('#mother_children_0__delete + ins')->each(static function (Crawler $checkbox): void {
            $checkbox->click();
        });

        $this->client->submit($form);

        self::assertSelectorTextContains('.alert-success', 'Item "1" has been successfully updated.');
    }

    public function testMarkingARowForDeletionKeepsTheOtherRowsRequired(): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/admin/tests/app/mother/2/edit?uniqid=mother');
        static::assertSame([true, true], $this->requiredNames());

        $crawler->filter('#mother_children_0__delete + ins')->click();

        static::assertSame([false, true], $this->requiredNames());
    }

    public function testTriggerCollectionValidation(): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/admin/tests/app/mother/1/edit?uniqid=mother');

        $form = $crawler->selectButton('Update')->form();
        $form['mother[children][0][name]'] = '';

        $this->client->submit($form);

        self::assertSelectorTextContains('.alert-danger', 'An error has occurred during update of item "1".');
    }

    /**
     * Whether the names of the two children are required.
     *
     * @return mixed
     */
    private function requiredNames()
    {
        return $this->client->executeScript('return [0, 1].map((row) => document.getElementById(`mother_children_${row}_name`).required);');
    }
}
