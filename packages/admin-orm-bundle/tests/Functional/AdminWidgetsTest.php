<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Vivace\AdminORMBundle\Tests\Functional;

use Symfony\Component\HttpFoundation\Request;

/**
 * The widgets of MotherWithWidgetsAdmin in the browser, on the first mother of the fixtures.
 */
final class AdminWidgetsTest extends BasePantherTestCase
{
    private const EDIT = '/admin/mother-with-widgets/1/edit?uniqid=mother';

    public function testCreatingAChildInTheModalOfTheAutocompleteAddsOneHiddenInput(): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, self::EDIT);
        $children = $this->hiddenValuesOfTheChildren();
        static::assertNotSame([], $children);

        $crawler->filter('#field_actions_mother_children .vivace-ba-action')->click();
        $crawler = $this->client->waitForVisibility('#field_dialog_mother_children button[name="btn_create"]');

        $form = $crawler->filter('#field_dialog_mother_children button[name="btn_create"]')->form();
        $prefix = $this->formName($form->getValues());
        $form[$prefix.'[name]'] = 'Child from the modal';
        $form[$prefix.'[anotherName]'] = 'Another name from the modal';
        $this->client->submit($form);
        $this->client->waitForInvisibility('#field_dialog_mother_children');
        $this->waitForAjax();

        // One input more, for the created child, and none twice.
        $after = $this->hiddenValuesOfTheChildren();
        static::assertCount(\count($children) + 1, $after);
        static::assertSame($children, \array_slice($after, 0, \count($children)));
        static::assertSame($after, array_values(array_unique($after)));
    }

    public function testALinkInTheModalSendsOneRequestHoweverOftenItOpened(): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, self::EDIT);

        for ($opening = 1; $opening <= 3; ++$opening) {
            if ($opening > 1) {
                $this->client->executeScript('jQuery("#field_dialog_mother_children").modal("hide");');
                $this->client->wait(10)->until(static fn ($driver): bool => true === $driver->executeScript('return 0 === jQuery(".modal-backdrop").length;'));
            }

            $crawler->filter('#field_actions_mother_children .vivace-ba-action')->click();
            $this->client->waitForVisibility('#field_dialog_mother_children button[name="btn_create"]');
            $this->waitForAjax();
        }

        // A link in the content of the modal, as a form can have one, loads its page into the modal.
        $this->client->executeScript(<<<'JS'
            window.requestsOfTheTest = 0;
            jQuery(document).on('ajaxSend', function () { window.requestsOfTheTest += 1; });
            jQuery('#field_dialog_mother_children .modal-body').append('<a id="link_of_the_test" href="/admin/tests/app/child/create">link</a>');
            JS);
        $this->client->getCrawler()->filter('#link_of_the_test')->click();
        $this->waitForAjax();

        static::assertSame(1, $this->client->executeScript('return window.requestsOfTheTest;'));
    }

    public function testTheSortableChoiceShowsTheSavedOrderOfIntegers(): void
    {
        $this->client->request(Request::METHOD_GET, self::EDIT);
        $this->client->wait(10)->until(static fn ($driver): bool => true === $driver->executeScript('return undefined !== jQuery("#mother_numbers").data("select2");'));

        static::assertSame('3,1', $this->client->executeScript('return document.getElementById("mother_numbers").value;'));
        static::assertSame(['Three', 'One'], $this->client->executeScript(<<<'JS'
            return Array.from(jQuery('#mother_numbers').data('select2').$container.find('.select2-selection__choice'))
                .map((choice) => choice.title);
            JS));
    }

    public function testAnItemAddedToACollectionWithAGapInItsKeysGetsAKeyOfItsOwn(): void
    {
        $crawler = $this->client->request(Request::METHOD_GET, self::EDIT);
        static::assertSame(['mother_names_0', 'mother_names_2'], $this->idsOfTheNames());

        $crawler->filter('#mother_names .vivace-collection-add')->click();

        static::assertSame(['mother_names_0', 'mother_names_2', 'mother_names_3'], $this->idsOfTheNames());
    }

    /**
     * @return list<string>
     */
    private function hiddenValuesOfTheChildren(): array
    {
        $values = $this->client->executeScript('return Array.from(document.querySelectorAll("#mother_children_hidden_inputs_wrap input")).map((input) => input.value);');
        static::assertIsArray($values);

        return array_values(array_map(strval(...), $values));
    }

    /**
     * @return list<string>
     */
    private function idsOfTheNames(): array
    {
        $ids = $this->client->executeScript('return Array.from(document.querySelectorAll("#mother_names input[type=text]")).map((input) => input.id);');
        static::assertIsArray($ids);

        return array_values(array_map(strval(...), $ids));
    }

    /**
     * The name of the form in the modal, the random unique id of the child admin.
     *
     * @param array<string, mixed> $values
     */
    private function formName(array $values): string
    {
        foreach (array_keys($values) as $name) {
            if (1 === preg_match('/^(\w+)\[name\]$/', $name, $matches)) {
                return $matches[1];
            }
        }

        static::fail('The form in the modal has no field "name".');
    }

    private function waitForAjax(): void
    {
        $this->client->wait(10)->until(static fn ($driver): bool => true === $driver->executeScript('return 0 === jQuery.active;'));
    }
}
