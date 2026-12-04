Batch Actions
=============

A batch action runs on several objects at once: users check the rows of the
list (or "All elements" for every object that matches the filters), pick the
action below the list and confirm. The ``delete`` batch action, which deletes
the selected objects, is there whenever the admin has the ``delete`` route and
the user may delete; you add your own actions for anything else, for example
to publish or to archive several objects.

Batch actions need the ``batch`` route of the admin. When the admin has no
batch action, or the user may use none of them, the list shows no checkboxes.

Defining Batch Actions
----------------------

The ``configureBatchActions()`` method of the admin receives the batch actions
as an array and returns it. The key is the name of the action, the value its
settings:

``label``
    The text in the list of actions. By default, the label translator strategy
    of the admin creates it from the name of the action.

``translation_domain``
    The translation domain of the label (default: the one of the admin);
    ``false`` shows the label as it is.

``ask_confirmation``
    Whether users confirm the action on a page of its own before it runs
    (default ``true``).

``template``
    The template of this confirmation page, instead of the ``batch_confirmation``
    template of the admin.

``controller``
    The controller that runs the action (see `Running the Action in Another
    Controller`_). Without it, the action runs in the controller of the admin.

Add an action only when the admin has the routes it needs and the user may use
them, so the list never offers an action that fails. This admin adds a
``ship`` action for users who may edit orders::

    // src/Admin/OrderAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;

    final class OrderAdmin extends AbstractAdmin
    {
        protected function configureBatchActions(array $actions): array
        {
            if ($this->hasRoute('edit') && $this->hasAccess('edit')) {
                $actions['ship'] = [
                    'label' => 'Mark as shipped',
                    'translation_domain' => 'messages',
                    'ask_confirmation' => true,
                ];
            }

            return $actions;
        }
    }

To remove the ``delete`` batch action, unset it::

    // src/Admin/ProductAdmin.php
    protected function configureBatchActions(array $actions): array
    {
        unset($actions['delete']);

        return $actions;
    }

Admin extensions change the batch actions of several admins with their own
``configureBatchActions()`` method (see :doc:`/reference/extensions`).

Running the Action in the Admin Controller
------------------------------------------

Without the ``controller`` setting, the controller of the admin runs the
action in a method named ``batchAction`` followed by the name of the action in
camel case: ``batchActionShip()`` for ``ship``, ``batchActionMarkPaid()`` for
``mark_paid``. Give the admin a controller of its own that extends
``Vivace\AdminBundle\Controller\CRUDController`` (see
:doc:`/reference/architecture`) and add the method there.

The method receives a ``Vivace\AdminBundle\Datagrid\ProxyQueryInterface``: the
query of the list with the current filters, limited to the selected objects
(or not limited, when the user chose "All elements"). It may also take the
``Symfony\Component\HttpFoundation\Request``. The method checks the access
itself, does the work and returns a response, usually a redirect to the
list::

    // src/Controller/Admin/OrderAdminController.php
    namespace App\Controller\Admin;

    use App\Entity\Order;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    use Vivace\AdminBundle\Controller\CRUDController;
    use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;

    /**
     * @extends CRUDController<Order>
     */
    final class OrderAdminController extends CRUDController
    {
        /**
         * @param ProxyQueryInterface<Order> $query
         */
        public function batchActionShip(ProxyQueryInterface $query): RedirectResponse
        {
            $this->admin->checkAccess('edit');

            $shipped = 0;
            foreach ($query->execute() as $order) {
                $order->ship(new \DateTimeImmutable());
                $this->admin->update($order);
                ++$shipped;
            }

            $this->addFlash(
                'vivace_flash_success',
                $this->trans('%count% orders marked as shipped.', ['%count%' => $shipped], 'messages')
            );

            return $this->redirectToList();
        }
    }

``$this->admin->update()`` saves each object and calls the saving hooks of the
admin and its extensions. For many objects, a query of your own (for example a
DQL ``UPDATE``) is faster, but skips these hooks.

Running the Action in Another Controller
----------------------------------------

The ``controller`` setting runs the action in any controller, so the code
doesn't need a controller of the admin. The value is the controller in the
``Class::method`` notation of Symfony::

    // src/Admin/ProductAdmin.php
    use App\Controller\Admin\MergeProductsController;

    protected function configureBatchActions(array $actions): array
    {
        if ($this->hasRoute('edit') && $this->hasAccess('edit')
            && $this->hasRoute('delete') && $this->hasAccess('delete')
        ) {
            $actions['merge'] = [
                'label' => 'Merge',
                'translation_domain' => 'messages',
                'controller' => MergeProductsController::class.'::merge',
            ];
        }

        return $actions;
    }

The controller is an ordinary Symfony controller without a route, registered
as a service with the ``controller.service_arguments`` tag (any controller in
``src/Controller/`` that extends ``AbstractController`` gets it through
autoconfiguration). Its arguments are resolved like those of any controller:
an argument of the type ``ProxyQueryInterface`` receives the query of the
selected objects, an argument of the type ``Vivace\AdminBundle\Admin\AdminInterface``
the admin, and the ``Request`` the submitted data::

    // src/Controller/Admin/MergeProductsController.php
    namespace App\Controller\Admin;

    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    use Symfony\Component\HttpFoundation\Request;
    use Vivace\AdminBundle\Admin\AdminInterface;
    use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminBundle\Exception\ModelManagerThrowable;

    final class MergeProductsController extends AbstractController
    {
        public function merge(ProxyQueryInterface $query, AdminInterface $admin, Request $request): RedirectResponse
        {
            $admin->checkAccess('edit');
            $admin->checkAccess('delete');

            $listUrl = $admin->generateUrl('list', ['filter' => $admin->getFilterParameters()]);
            $modelManager = $admin->getModelManager();

            $targetId = $request->request->get('targetId');
            $target = null !== $targetId ? $modelManager->find($admin->getClass(), $targetId) : null;
            if (null === $target) {
                $this->addFlash('vivace_flash_info', 'Choose the product to merge into.');

                return $this->redirect($listUrl);
            }

            try {
                foreach ($query->execute() as $product) {
                    if ($product === $target) {
                        continue;
                    }

                    // move the stock, the orders and so on to $target here

                    $modelManager->delete($product);
                }

                $modelManager->update($target);
                $this->addFlash('vivace_flash_success', 'The products have been merged.');
            } catch (ModelManagerThrowable) {
                $this->addFlash('vivace_flash_error', 'The products could not be merged.');
            }

            return $this->redirect($listUrl);
        }
    }

Changing the Selection
----------------------

By default, a batch action runs only when at least one row is checked or "All
elements" is chosen; otherwise the list shows a message and nothing happens.
An action that needs more input reads it from the request in its controller,
like the ``targetId`` of the merge action above, and redirects with a message
when it is missing.

The checkbox of each row comes from the ``batch`` template of the admin.
Override it to submit more data with the action. For the merge action, a radio
button chooses the product to merge into:

.. code-block:: html+twig

    {# templates/admin/product/list__batch.html.twig #}
    {% extends get_admin_template('base_list_field', admin.code) %}

    {% block field %}
        <input type="checkbox" name="idx[]" value="{{ admin.id(object) }}">

        {# the product to merge the others into #}
        <input type="radio" name="targetId" value="{{ admin.id(object) }}">
    {% endblock %}

Set the template in the ``configure()`` method of the admin, so other admins
keep the default one::

    // src/Admin/ProductAdmin.php
    protected function configure(): void
    {
        $this->setTemplate('batch', 'admin/product/list__batch.html.twig');
    }

The confirmation page keeps all submitted data and sends it again with the
confirmation, so ``targetId`` reaches the controller in both cases.

Changing the Query Before the Action
------------------------------------

The ``preBatchAction()`` method of the admin runs before every batch action,
after the confirmation. It receives the name of the action, the query, the
identifiers of the selected objects (by reference, so you can change them) and
whether the user chose "All elements"::

    // src/Admin/OrderAdmin.php
    use App\Enum\OrderStatus;
    use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface as ORMProxyQueryInterface;

    public function preBatchAction(string $actionName, ProxyQueryInterface $query, array &$idx, bool $allElements = false): void
    {
        if ('ship' !== $actionName) {
            return;
        }

        // only paid orders are shipped, whatever the user selected
        \assert($query instanceof ORMProxyQueryInterface);
        $queryBuilder = $query->getQueryBuilder();
        $rootAlias = current($queryBuilder->getRootAliases());
        $queryBuilder
            ->andWhere($rootAlias.'.status = :paid')
            ->setParameter('paid', OrderStatus::Paid);
    }

Admin extensions have the same hook, with the admin as the first argument:
``preBatchAction(AdminInterface $admin, string $actionName, ProxyQueryInterface $query, array &$idx, bool $allElements)``.
