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

namespace Vivace\AdminBundle\Tests\Block;

use Symfony\Component\DependencyInjection\Container;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\Block\AdminListBlockService;
use Vivace\AdminBundle\Templating\TemplateRegistryInterface;
use Vivace\BlockBundle\Test\BlockServiceTestCase;

/**
 * @author Sullivan Senechal <soullivaneuh@gmail.com>
 */
final class AdminListBlockServiceTest extends BlockServiceTestCase
{
    private Pool $pool;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pool = new Pool(new Container());
    }

    public function testDefaultSettings(): void
    {
        $blockService = new AdminListBlockService($this->twig, $this->pool, static::createStub(TemplateRegistryInterface::class));
        $blockContext = $this->getBlockContext($blockService);

        self::assertSettings([
            'groups' => false,
        ], $blockContext);
    }
}
