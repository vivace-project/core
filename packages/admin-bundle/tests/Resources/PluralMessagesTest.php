<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Vivace\AdminBundle\Tests\Resources;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Translation\Loader\XliffFileLoader;
use Symfony\Component\Translation\Translator;

/**
 * The messages translated with a number: the translator picks their form by the plural rule of the language and
 * throws when the message has no form at that position, which turns the page into an error.
 */
final class PluralMessagesTest extends TestCase
{
    private const DOMAIN = 'VivaceAdminBundle';

    /**
     * The batch confirmation counts the selected elements, the pager the results of a list.
     */
    private const MESSAGES = ['message_batch_confirmation', 'list_results_count'];

    #[DataProvider('provideLanguageCases')]
    public function testEveryCountHasAForm(string $file, string $locale): void
    {
        $translator = self::translator($file, $locale);
        $missing = [];

        foreach (self::MESSAGES as $message) {
            for ($count = 0; $count <= 250; ++$count) {
                try {
                    $translator->trans($message, ['%count%' => $count], self::DOMAIN, $locale);
                } catch (\InvalidArgumentException) {
                    $missing[] = \sprintf('"%s" for %d', $message, $count);
                }
            }
        }

        static::assertSame([], $missing, \sprintf('Messages without a form in %s.', basename($file)));
    }

    /**
     * From 2 on: a language may write one result as a word, and say "no data" instead of 0 results.
     */
    #[DataProvider('provideLanguageCases')]
    public function testTheResultCountShowsTheNumberOfResults(string $file, string $locale): void
    {
        $translator = self::translator($file, $locale);

        for ($count = 2; $count <= 250; ++$count) {
            static::assertStringContainsString(
                (string) $count,
                $translator->trans('list_results_count', ['%count%' => $count], self::DOMAIN, $locale),
                \sprintf('"list_results_count" in %s for %d.', basename($file), $count)
            );
        }
    }

    /**
     * The end of forms that only the plural rule of the language gives, where the messages had them wrong.
     *
     * @return iterable<string, array{string, string, int, non-empty-string}>
     */
    public static function provideTheFormOfACountCases(): iterable
    {
        yield 'fr, no result' => ['fr', 'list_results_count', 0, '0 résultat'];
        yield 'lt, 21 results' => ['lt', 'list_results_count', 21, '21 rezultatas'];
        yield 'lv, 21 results' => ['lv', 'list_results_count', 21, '21 rezultāts'];
        yield 'ru, 21 results' => ['ru', 'list_results_count', 21, 'Всего 21 запись'];
        yield 'ru, 22 results' => ['ru', 'list_results_count', 22, 'Всего 22 записи'];
        yield 'sl, 101 results' => ['sl', 'list_results_count', 101, '101 rezultat'];
        yield 'uk, no result' => ['uk', 'list_results_count', 0, 'Дані відсутні'];
        yield 'uk, 21 results' => ['uk', 'list_results_count', 21, 'Всього 21 запис'];
        yield 'hr, 2 selected' => ['hr', 'message_batch_confirmation', 2, 'nad 2 odabrana unosa?'];
        yield 'hr, 5 selected' => ['hr', 'message_batch_confirmation', 5, 'nad 5 odabranih unosa?'];
        yield 'lv, 21 selected' => ['lv', 'message_batch_confirmation', 21, 'to 21 atlasītajam elementam?'];
        yield 'ru, 21 selected' => ['ru', 'message_batch_confirmation', 21, 'для 21 выбранного элемента?'];
        yield 'tr, 3 selected' => ['tr', 'message_batch_confirmation', 3, '3 kayıt için onaylıyor musunuz?'];
        yield 'uk, 21 selected' => ['uk', 'message_batch_confirmation', 21, 'для 21 обраного елемента?'];
    }

    /**
     * @param non-empty-string $form
     */
    #[DataProvider('provideTheFormOfACountCases')]
    public function testTheFormOfACount(string $locale, string $message, int $count, string $form): void
    {
        $file = \sprintf('%s/src/Resources/translations/%s.%s.xliff', \dirname(__DIR__, 2), self::DOMAIN, $locale);

        static::assertStringEndsWith($form, self::translator($file, $locale)->trans($message, ['%count%' => $count], self::DOMAIN, $locale));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideLanguageCases(): iterable
    {
        $files = glob(\dirname(__DIR__, 2).'/src/Resources/translations/VivaceAdminBundle.*.xliff');
        static::assertNotFalse($files);
        static::assertNotSame([], $files);

        foreach ($files as $file) {
            $locale = explode('.', basename($file))[1];

            yield $locale => [$file, $locale];
        }
    }

    private static function translator(string $file, string $locale): Translator
    {
        $translator = new Translator($locale);
        $translator->addLoader('xliff', new XliffFileLoader());
        $translator->addResource('xliff', $file, $locale, self::DOMAIN);

        return $translator;
    }
}
