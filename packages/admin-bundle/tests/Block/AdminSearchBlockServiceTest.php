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

use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\Response;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Admin\Pool;
use Vivace\AdminBundle\Block\AdminSearchBlockService;
use Vivace\AdminBundle\Datagrid\DatagridInterface;
use Vivace\AdminBundle\Datagrid\PagerInterface;
use Vivace\AdminBundle\Search\SearchableFilterInterface;
use Vivace\AdminBundle\Search\SearchHandler;
use Vivace\AdminBundle\Templating\TemplateRegistryInterface;
use Vivace\BlockBundle\Test\BlockServiceTestCase;

/**
 * @author Sullivan Senechal <soullivaneuh@gmail.com>
 */
final class AdminSearchBlockServiceTest extends BlockServiceTestCase
{
    private Pool $pool;

    private SearchHandler $searchHandler;

    /**
     * @var TemplateRegistryInterface&MockObject
     */
    private TemplateRegistryInterface $templateRegistry;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pool = new Pool(new Container());
        $this->searchHandler = new SearchHandler();
        $this->templateRegistry = $this->createMock(TemplateRegistryInterface::class);
        $this->templateRegistry->method('getTemplate')->willReturn('@VivaceAdmin/Block/block_search_result.html.twig');
    }

    public function testDefaultSettings(): void
    {
        $blockService = new AdminSearchBlockService(
            $this->twig,
            $this->pool,
            $this->searchHandler,
            $this->templateRegistry,
            'show',
            'show'
        );
        $blockContext = $this->getBlockContext($blockService);

        self::assertSettings([
            'admin_code' => '',
            'query' => '',
            'page' => 0,
            'per_page' => 10,
            'icon' => 'fas fa-list',
        ], $blockContext);
    }

    public function testGlobalSearchReturnsResponse(): void
    {
        $datagrid = static::createStub(DatagridInterface::class);

        $admin = $this->createMock(AdminInterface::class);
        $admin
            ->method('getDatagrid')
            ->willReturn($datagrid);

        $filter = $this->createMock(SearchableFilterInterface::class);
        $filter
            ->method('isSearchEnabled')
            ->willReturn(true);

        $datagrid
            ->method('getFilters')
            ->willReturn([$filter]);

        $datagrid
            ->method('getPager')
            ->willReturn(static::createStub(PagerInterface::class));

        $adminCode = 'code';
        $container = new Container();
        $container->set($adminCode, $admin);
        $pool = new Pool($container, [$adminCode]);

        $blockService = new AdminSearchBlockService(
            $this->twig,
            $pool,
            $this->searchHandler,
            $this->templateRegistry,
            'show',
            'show'
        );
        $blockContext = $this->getBlockContext($blockService);
        $blockContext->setSetting('admin_code', $adminCode);

        $admin->expects(static::once())->method('checkAccess')->with('list');

        $response = $blockService->execute($blockContext);

        static::assertSame('', $response->getContent());
        static::assertSame(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGlobalSearchReturnsEmptyWhenFiltersAreDisabled(): void
    {
        $adminCode = 'code';

        $admin = $this->createMock(AdminInterface::class);
        $admin
            ->method('getCode')
            ->willReturn($adminCode);

        $container = new Container();
        $container->set($adminCode, $admin);
        $pool = new Pool($container, [$adminCode]);

        $blockService = new AdminSearchBlockService(
            $this->twig,
            $pool,
            $this->searchHandler,
            $this->templateRegistry,
            'show',
            'show'
        );
        $blockContext = $this->getBlockContext($blockService);
        $blockContext->setSetting('admin_code', $adminCode);

        $this->searchHandler->configureAdminSearch([$adminCode => false]);
        $admin->expects(static::once())->method('checkAccess')->with('list');

        $this->twig->expects(static::never())->method('render');

        $response = $blockService->execute($blockContext);

        static::assertSame('', $response->getContent());
        static::assertSame(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}
