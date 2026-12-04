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

namespace Vivace\AdminORMBundle\Filter;

use Doctrine\ORM\Query\Expr\Composite;
use Vivace\AdminBundle\Search\ChainableFilterInterface;

/**
 * @author Javier Spagnoletti <phansys@gmail.com>
 */
interface GroupableConditionAwareInterface extends ChainableFilterInterface
{
    public function setConditionGroup(Composite $conditionGroup): void;

    public function getConditionGroup(): Composite;

    public function hasConditionGroup(): bool;
}
