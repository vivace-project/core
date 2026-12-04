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

namespace Vivace\AdminBundle\Tests\Twig;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Vivace\AdminBundle\Twig\SecurityRuntime;

final class SecurityRuntimeTest extends TestCase
{
    public function testIsGrantedAffirmative(): void
    {
        $securityChecker = $this->createMock(AuthorizationCheckerInterface::class);
        $securityRuntime = new SecurityRuntime($securityChecker);

        $securityChecker->expects(static::atLeast(2))
            ->method('isGranted')
            ->willReturnMap([
                ['foo', null, false],
                ['bar', null, true],
            ]);

        static::assertTrue($securityRuntime->isGrantedAffirmative(['foo', 'bar']));
        static::assertFalse($securityRuntime->isGrantedAffirmative('foo'));
        static::assertTrue($securityRuntime->isGrantedAffirmative('bar'));
    }
}
