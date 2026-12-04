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

namespace Vivace\AdminBundle\Tests\Event;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Contracts\EventDispatcher\Event;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\Builder\DatagridBuilderInterface;
use Vivace\AdminBundle\Builder\FormContractorInterface;
use Vivace\AdminBundle\Builder\ListBuilderInterface;
use Vivace\AdminBundle\Builder\ShowBuilderInterface;
use Vivace\AdminBundle\Datagrid\DatagridInterface;
use Vivace\AdminBundle\Datagrid\DatagridMapper;
use Vivace\AdminBundle\Datagrid\ListMapper;
use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
use Vivace\AdminBundle\Event\AdminEventExtension;
use Vivace\AdminBundle\Event\BatchActionEvent;
use Vivace\AdminBundle\Event\ConfigureEvent;
use Vivace\AdminBundle\Event\ConfigureQueryEvent;
use Vivace\AdminBundle\Event\PersistenceEvent;
use Vivace\AdminBundle\FieldDescription\FieldDescriptionCollection;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Show\ShowMapper;

final class AdminEventExtensionTest extends TestCase
{
    /**
     * @param list<mixed> $args
     */
    public function getExtension(array $args): AdminEventExtension
    {
        $eventDispatcher = $this->createMock(EventDispatcherInterface::class);
        $stub = $eventDispatcher->expects(static::once())->method('dispatch');
        $stub->with(...$args);

        return new AdminEventExtension($eventDispatcher);
    }

    public function getConfigureEventClosure(string $type): callable
    {
        return static function (Event $event) use ($type): bool {
            if (!$event instanceof ConfigureEvent) {
                return false;
            }

            if ($event->getType() !== $type) {
                return false;
            }

            return true;
        };
    }

    public function getConfigurePersistenceClosure(string $type): callable
    {
        return static function (Event $event) use ($type): bool {
            if (!$event instanceof PersistenceEvent) {
                return false;
            }

            if ($event->getType() !== $type) {
                return false;
            }

            return true;
        };
    }

    public function testConfigureFormFields(): void
    {
        $this
            ->getExtension([
                static::callback($this->getConfigureEventClosure(ConfigureEvent::TYPE_FORM)),
                static::equalTo('vivace.admin.event.configure.form'),
            ])
            ->configureFormFields(new FormMapper(
                static::createStub(FormContractorInterface::class),
                static::createStub(FormBuilderInterface::class),
                static::createStub(AdminInterface::class)
            ));
    }

    public function testConfigureListFields(): void
    {
        $this
            ->getExtension([
                static::callback($this->getConfigureEventClosure(ConfigureEvent::TYPE_LIST)),
                static::equalTo('vivace.admin.event.configure.list'),
            ])
            ->configureListFields(new ListMapper(
                static::createStub(ListBuilderInterface::class),
                new FieldDescriptionCollection(),
                static::createStub(AdminInterface::class)
            ));
    }

    public function testConfigureDatagridFields(): void
    {
        $this
            ->getExtension([
                static::callback($this->getConfigureEventClosure(ConfigureEvent::TYPE_DATAGRID)),
                static::equalTo('vivace.admin.event.configure.datagrid'),
            ])
            ->configureDatagridFilters(new DatagridMapper(
                static::createStub(DatagridBuilderInterface::class),
                static::createStub(DatagridInterface::class),
                static::createStub(AdminInterface::class)
            ));
    }

    public function testConfigureShowFields(): void
    {
        $this
            ->getExtension([
                static::callback($this->getConfigureEventClosure(ConfigureEvent::TYPE_SHOW)),
                static::equalTo('vivace.admin.event.configure.show'),
            ])
            ->configureShowFields(new ShowMapper(
                static::createStub(ShowBuilderInterface::class),
                new FieldDescriptionCollection(),
                static::createStub(AdminInterface::class)
            ));
    }

    public function testPreUpdate(): void
    {
        $this->getExtension([
            static::callback($this->getConfigurePersistenceClosure(PersistenceEvent::TYPE_PRE_UPDATE)),
            static::equalTo('vivace.admin.event.persistence.pre_update'),
        ])->preUpdate(static::createStub(AdminInterface::class), new \stdClass());
    }

    public function testConfigureQuery(): void
    {
        $this->getExtension([
            static::isInstanceOf(ConfigureQueryEvent::class),
            static::equalTo('vivace.admin.event.configure.query'),
        ])->configureQuery(static::createStub(AdminInterface::class), static::createStub(ProxyQueryInterface::class));
    }

    public function testPostUpdate(): void
    {
        $this->getExtension([
            static::callback($this->getConfigurePersistenceClosure(PersistenceEvent::TYPE_POST_UPDATE)),
            static::equalTo('vivace.admin.event.persistence.post_update'),
        ])->postUpdate(static::createStub(AdminInterface::class), new \stdClass());
    }

    public function testPrePersist(): void
    {
        $this->getExtension([
            static::callback($this->getConfigurePersistenceClosure(PersistenceEvent::TYPE_PRE_PERSIST)),
            static::equalTo('vivace.admin.event.persistence.pre_persist'),
        ])->prePersist(static::createStub(AdminInterface::class), new \stdClass());
    }

    public function testPostPersist(): void
    {
        $this->getExtension([
            static::callback($this->getConfigurePersistenceClosure(PersistenceEvent::TYPE_POST_PERSIST)),
            static::equalTo('vivace.admin.event.persistence.post_persist'),
        ])->postPersist(static::createStub(AdminInterface::class), new \stdClass());
    }

    public function testPreRemove(): void
    {
        $this->getExtension([
            static::callback($this->getConfigurePersistenceClosure(PersistenceEvent::TYPE_PRE_REMOVE)),
            static::equalTo('vivace.admin.event.persistence.pre_remove'),
        ])->preRemove(static::createStub(AdminInterface::class), new \stdClass());
    }

    public function testPostRemove(): void
    {
        $this->getExtension([
            static::callback($this->getConfigurePersistenceClosure(PersistenceEvent::TYPE_POST_REMOVE)),
            static::equalTo('vivace.admin.event.persistence.post_remove'),
        ])->postRemove(static::createStub(AdminInterface::class), new \stdClass());
    }

    public function testPreBatchAction(): void
    {
        $admin = static::createStub(AdminInterface::class);
        $proxyQuery = static::createStub(ProxyQueryInterface::class);
        $idx = [1, 2, 3];

        $this->getExtension([
            static::callback(
                static function (Event $event) use (&$idx): bool {
                    if (!$event instanceof BatchActionEvent) {
                        return false;
                    }

                    if (BatchActionEvent::TYPE_PRE_BATCH_ACTION !== $event->getType()) {
                        return false;
                    }

                    if ('delete' !== $event->getActionName()) {
                        return false;
                    }

                    $idx[] = 4; // Test if this was passed by reference correctly everywhere
                    if ($event->getIdx() !== $idx) {
                        return false;
                    }

                    return true;
                }
            ),
            static::equalTo('vivace.admin.event.batch_action.pre_batch_action'),
        ])->preBatchAction($admin, 'delete', $proxyQuery, $idx, false);
    }
}
