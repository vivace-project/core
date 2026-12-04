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
use Vivace\AdminBundle\Translator\NoopLabelTranslatorStrategy;

final class NoopLabelTranslatorStrategyTest extends TestCase
{
    public function testLabel(): void
    {
        $strategy = new NoopLabelTranslatorStrategy();

        static::assertSame('isValid', $strategy->getLabel('isValid', 'form', 'label'));
        static::assertSame('isValid_SuperCool', $strategy->getLabel('isValid_SuperCool', 'form', 'label'));
    }
}
