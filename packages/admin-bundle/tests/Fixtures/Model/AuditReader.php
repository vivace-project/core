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

namespace Vivace\AdminBundle\Tests\Fixtures\Model;

use Vivace\AdminBundle\Model\AuditReaderInterface;
use Vivace\AdminBundle\Model\Revision;

/**
 * @phpstan-implements AuditReaderInterface<object>
 */
final class AuditReader implements AuditReaderInterface
{
    public function find(string $className, $id, $revisionId): object
    {
        return new $className();
    }

    public function findRevisionHistory(string $className, int $limit = 20, int $offset = 0): array
    {
        return [
            new Revision(1, new \DateTime(), 'Jack'),
        ];
    }

    public function findRevision(string $className, $revisionId): Revision
    {
        return new Revision(1, new \DateTime(), 'Jack');
    }

    public function findRevisions(string $className, $id): array
    {
        return [
            new Revision(1, new \DateTime(), 'Jack'),
        ];
    }

    public function diff(string $className, $id, $oldRevisionId, $newRevisionId): array
    {
        return [];
    }
}
