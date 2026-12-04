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
 * This class is intended to be used when testing with 3-level admin nesting.
 * PostAdmin -> CommentAdmin -> CommentVoteAdmin.
 *
 * @phpstan-extends AbstractAdmin<object>
 */
final class CommentVoteAdmin extends AbstractAdmin
{
}
