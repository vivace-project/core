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
use Vivace\AdminBundle\Route\RouteCollectionInterface;

/**
 * @phpstan-extends AbstractAdmin<object>
 */
class CommentAdmin extends AbstractAdmin
{
    public function setClassnameLabel(string $label): void
    {
        $this->classnameLabel = $label;
    }

    public function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection->remove('edit');
    }
}
