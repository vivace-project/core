<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Vivace\AdminBundle\Tests\Bridge\Exporter;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\ArrayNode;
use Symfony\Component\Config\Definition\EnumNode;
use Symfony\Component\Config\Definition\PrototypedArrayNode;
use Symfony\Component\Translation\Loader\XliffFileLoader;
use Vivace\Exporter\Bridge\Symfony\DependencyInjection\Configuration;

/**
 * The export menu of a list shows the label "export_format_<format>" of each format; without a translation, it
 * shows that key.
 */
final class ExportFormatTranslationTest extends TestCase
{
    #[DataProvider('provideEveryFormatOfTheExporterHasALabelCases')]
    public function testEveryFormatOfTheExporterHasALabel(string $file, string $locale): void
    {
        $catalogue = (new XliffFileLoader())->load($file, $locale, 'VivaceAdminBundle');

        foreach (self::formats() as $format) {
            $key = 'export_format_'.$format;

            static::assertTrue($catalogue->has($key, 'VivaceAdminBundle'), \sprintf('"%s" is missing in %s.', $key, basename($file)));
            static::assertNotSame('', $catalogue->get($key, 'VivaceAdminBundle'), \sprintf('"%s" is empty in %s.', $key, basename($file)));
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideEveryFormatOfTheExporterHasALabelCases(): iterable
    {
        $files = glob(\dirname(__DIR__, 3).'/src/Resources/translations/VivaceAdminBundle.*.xliff');
        static::assertNotFalse($files);
        static::assertNotSame([], $files);

        foreach ($files as $file) {
            $locale = explode('.', basename($file))[1];

            yield $locale => [$file, $locale];
        }
    }

    public function testTheFormatsComeFromTheExporter(): void
    {
        static::assertContains('csv', self::formats());
        static::assertContains('ods', self::formats());
    }

    /**
     * The formats the configuration of the exporter accepts in "default_writers".
     *
     * @return list<string>
     */
    private static function formats(): array
    {
        $tree = (new Configuration())->getConfigTreeBuilder()->buildTree();
        static::assertInstanceOf(ArrayNode::class, $tree);

        $exporter = $tree->getChildren()['exporter'] ?? null;
        static::assertInstanceOf(ArrayNode::class, $exporter);

        $defaultWriters = $exporter->getChildren()['default_writers'] ?? null;
        static::assertInstanceOf(PrototypedArrayNode::class, $defaultWriters);

        $formats = $defaultWriters->getPrototype();
        static::assertInstanceOf(EnumNode::class, $formats);

        return array_values(array_map(static fn (mixed $format): string => (string) $format, $formats->getValues()));
    }
}
