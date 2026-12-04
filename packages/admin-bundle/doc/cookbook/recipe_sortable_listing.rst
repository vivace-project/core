Sortable Lists
==============

Some objects have an order that people set by hand: the entries of a menu,
the partners on a website, the steps of a process. This recipe adds a
position to such objects and buttons that move an object up or down in the
list.

To order the items of a one-to-many association inside the form of their
parent, for example the images of a gallery, you don't need this recipe: the
``sortable`` option of ``CollectionType`` lets users drag them into place (see
:doc:`/reference/form_types`).

The example orders the clients of an admin ``App\Admin\ClientAdmin``.

The Position
------------

The entity gets a position, and its repository two queries: the next free
position, and the neighbor of a client in one direction::

    // src/Entity/Client.php
    #[ORM\Column]
    private int $position = 0;

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): void
    {
        $this->position = $position;
    }

::

    // src/Repository/ClientRepository.php
    public function nextPosition(): int
    {
        return 1 + (int) $this->createQueryBuilder('c')
            ->select('MAX(c.position)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findNeighbor(Client $client, string $direction): ?Client
    {
        return $this->createQueryBuilder('c')
            ->where('up' === $direction ? 'c.position < :position' : 'c.position > :position')
            ->setParameter('position', $client->getPosition())
            ->orderBy('c.position', 'up' === $direction ? 'DESC' : 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

The Admin
---------

The admin sorts the list by position, puts new clients at the end and adds
the route of the action ``move``, with the direction in the path::

    // src/Admin/ClientAdmin.php
    namespace App\Admin;

    use App\Entity\Client;
    use App\Repository\ClientRepository;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\DatagridInterface;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Route\RouteCollectionInterface;

    /**
     * @extends AbstractAdmin<Client>
     */
    final class ClientAdmin extends AbstractAdmin
    {
        public function __construct(
            private ClientRepository $clients,
        ) {
            parent::__construct();
        }

        protected function configureDefaultSortValues(array &$sortValues): void
        {
            $sortValues[DatagridInterface::SORT_BY] = 'position';
            $sortValues[DatagridInterface::SORT_ORDER] = 'ASC';
        }

        protected function configureRoutes(RouteCollectionInterface $collection): void
        {
            $collection->add(
                'move',
                $this->getRouterIdParameter().'/move/{direction}',
                requirements: ['direction' => 'up|down'],
            );
        }

        protected function getAccessMapping(): array
        {
            return ['move' => 'EDIT'];
        }

        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->addIdentifier('name')
                ->add(ListMapper::NAME_ACTIONS, null, [
                    'actions' => [
                        'edit' => [],
                        'move' => ['template' => 'admin/client/list__action_move.html.twig'],
                    ],
                ]);
        }

        protected function prePersist(object $object): void
        {
            $object->setPosition($this->clients->nextPosition());
        }
    }

The Controller
--------------

The action swaps the positions of the client and its neighbor and returns to
the list, with the filters the user had set. The links carry a CSRF token,
because the action changes data::

    // src/Controller/ClientAdminController.php
    namespace App\Controller;

    use App\Entity\Client;
    use App\Repository\ClientRepository;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    use Symfony\Component\HttpFoundation\Request;
    use Vivace\AdminBundle\Controller\CRUDController;

    /**
     * @extends CRUDController<Client>
     */
    final class ClientAdminController extends CRUDController
    {
        public function __construct(
            private ClientRepository $clients,
        ) {
        }

        public function moveAction(Request $request, string $direction): RedirectResponse
        {
            $client = $this->assertObjectExists($request, true);
            \assert($client instanceof Client);
            $this->admin->checkAccess('move', $client);
            $this->validateCsrfToken($request, 'app.client.move');

            $neighbor = $this->clients->findNeighbor($client, $direction);

            if (null !== $neighbor) {
                $position = $client->getPosition();
                $client->setPosition($neighbor->getPosition());
                $neighbor->setPosition($position);

                $this->admin->update($client);
                $this->admin->update($neighbor);
            }

            return $this->redirectToList();
        }
    }

Register the admin with this controller:

.. code-block:: yaml

    # config/services.yaml
    services:
        admin.client:
            class: App\Admin\ClientAdmin
            tags:
                - { name: vivace.admin, model_class: App\Entity\Client, controller: App\Controller\ClientAdminController, manager_type: orm, label: Clients }

The Buttons
-----------

The template of the list action renders the two arrows. The controller reads
the CSRF token from the query parameter ``_vivace_csrf_token``:

.. code-block:: html+twig

    {# templates/admin/client/list__action_move.html.twig #}
    {% if admin.hasRoute('move') and admin.hasAccess('move', object) %}
        {% set token = csrf_token('app.client.move') %}
        <a href="{{ admin.generateObjectUrl('move', object, {direction: 'up', _vivace_csrf_token: token}) }}"
           class="btn btn-sm btn-default" title="Move up">
            <i class="fas fa-arrow-up" aria-hidden="true"></i>
        </a>
        <a href="{{ admin.generateObjectUrl('move', object, {direction: 'down', _vivace_csrf_token: token}) }}"
           class="btn btn-sm btn-default" title="Move down">
            <i class="fas fa-arrow-down" aria-hidden="true"></i>
        </a>
    {% endif %}

Users can still sort the list by other columns; the arrows always move a
client relative to its neighbors by position. Give the existing clients
distinct positions before you start, for example with an SQL update or a
migration.
