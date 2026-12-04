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

namespace Vivace\AdminBundle\Tests\Twig\Extension;

use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Vivace\AdminBundle\Twig\Extension\SecurityExtension;
use Vivace\AdminBundle\Twig\SecurityRuntime;

/**
 * NEXT_MAJOR: Remove this test.
 */
#[IgnoreDeprecations]
final class SecurityExtensionTest extends TestCase
{
    public function testIsGrantedAffirmative(): void
    {
        $securityChecker = $this->createMock(AuthorizationCheckerInterface::class);
        $twigExtension = new SecurityExtension(new SecurityRuntime($securityChecker));

        $securityChecker->expects(static::atLeast(2))
            ->method('isGranted')
            ->willReturnMap([
                ['foo', null, false],
                ['bar', null, true],
            ]);

        static::assertTrue($twigExtension->isGrantedAffirmative(['foo', 'bar']));
        static::assertFalse($twigExtension->isGrantedAffirmative('foo'));
        static::assertTrue($twigExtension->isGrantedAffirmative('bar'));
    }
}
