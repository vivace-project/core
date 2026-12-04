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

namespace Vivace\AdminBundle\Tests\Fixtures\Admin;

use Vivace\AdminBundle\Admin\AbstractAdmin;

/**
 * @phpstan-extends AbstractAdmin<object>
 */
final class FilteredAdmin extends AbstractAdmin
{
    protected function configureDefaultFilterValues(array &$filterValues): void
    {
        $filterValues['foo'] = [
            'type' => '1',
            'value' => 'bar',
        ];
        $filterValues['baz'] = [
            'type' => '2',
            'value' => 'test',
        ];
    }
}
