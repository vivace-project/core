<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Vivace\AdminORMBundle\Tests\Functional;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Panther\DomCrawler\Crawler;

/**
 * A multiple filter with a default value, which the filter form leaves out when it is unchanged and has to send as
 * empty when the user deselects every value; the books of the fixtures are all novels, the default is "Dystopian".
 */
final class DefaultFilterValuesTest extends BasePantherTestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideTheDefaultAppliesUntilItIsDeselectedCases(): iterable
    {
        yield 'select' => ['/admin/book-with-default-categories-as-select/list', 'jQuery("#filter_categories_value").val([]).trigger("change");'];
        yield 'checkboxes' => ['/admin/book-with-default-categories-as-checkboxes/list', 'document.querySelectorAll("[name=\"filter[categories][value][]\"]").forEach((checkbox) => { checkbox.checked = false; });'];
    }

    #[DataProvider('provideTheDefaultAppliesUntilItIsDeselectedCases')]
    public function testTheDefaultAppliesUntilItIsDeselected(string $list, string $deselect): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, $list);
        static::assertSame([], $this->books());

        $this->client->executeScript($deselect);
        $this->submitTheFilters($crawler);

        static::assertSame(['Book 1', 'Book 2', 'Don Quixote'], $this->books());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideTheUnchangedDefaultIsNotSentCases(): iterable
    {
        foreach (self::provideTheDefaultAppliesUntilItIsDeselectedCases() as $case => [$list]) {
            yield $case => [$list];
        }
    }

    #[DataProvider('provideTheUnchangedDefaultIsNotSentCases')]
    public function testTheUnchangedDefaultIsNotSent(string $list): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, $list);

        $this->submitTheFilters($crawler);

        static::assertStringNotContainsString('categories', (string) parse_url($this->client->getCurrentURL(), \PHP_URL_QUERY));
        static::assertSame([], $this->books());
    }

    private function submitTheFilters(Crawler $crawler): void
    {
        // A mark on the page with the form, so that the wait ends only on the page the form leads to.
        $this->client->executeScript('window.pageOfTheForm = true;');
        $crawler->selectButton('Filter')->click();

        $this->client->wait(10)->until(static fn ($driver): bool => true === $driver->executeScript('return undefined === window.pageOfTheForm && "complete" === document.readyState;'));
    }

    /**
     * @return list<string>
     */
    private function books(): array
    {
        $books = $this->client->executeScript('return Array.from(document.querySelectorAll("table.vivace-ba-list td.vivace-ba-list-field-string")).map((cell) => cell.textContent.trim());');
        static::assertIsArray($books);
        $books = array_map(strval(...), $books);
        sort($books);

        return $books;
    }
}
