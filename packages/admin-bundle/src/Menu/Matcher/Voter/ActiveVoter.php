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

namespace Vivace\AdminBundle\Menu\Matcher\Voter;

use Knp\Menu\ItemInterface;
use Knp\Menu\Matcher\Voter\VoterInterface;

/**
 * Active menu voter bases in extra `active`.
 *
 * @author Samusev Andrey <andrey.simfi@ya.ru>
 */
final class ActiveVoter implements VoterInterface
{
    public function matchItem(ItemInterface $item): ?bool
    {
        if (false === $item->getExtra('vivace_admin', false)) {
            return null;
        }

        $active = $item->getExtra('active');
        if (null === $active) {
            return null;
        }

        return (bool) $active;
    }
}
