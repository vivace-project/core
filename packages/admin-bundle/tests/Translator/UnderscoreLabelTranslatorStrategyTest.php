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

namespace Vivace\AdminBundle\Tests\Translator;

use PHPUnit\Framework\TestCase;
use Vivace\AdminBundle\Translator\UnderscoreLabelTranslatorStrategy;

final class UnderscoreLabelTranslatorStrategyTest extends TestCase
{
    public function testLabel(): void
    {
        $strategy = new UnderscoreLabelTranslatorStrategy();

        static::assertSame('datagrid.label_is_valid', $strategy->getLabel('isValid', 'datagrid', 'label'));
        static::assertSame('breadcrumb.link_is0_valid', $strategy->getLabel('is0Valid', 'breadcrumb', 'link'));
    }
}
