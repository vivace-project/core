Status Helper
=============

The ``vivace_status_class`` filter turns the status of an object into a CSS
class, for example to color a label by the status of an order. Which class an
object gets is decided by renderers that you write.

Writing a Renderer
------------------

A renderer implements ``Vivace\Twig\Status\StatusClassRendererInterface``:
``handlesObject()`` tells whether it knows the object, ``getStatusClass()``
returns the class::

    // src/Twig/OrderStatusRenderer.php
    namespace App\Twig;

    use App\Entity\Order;
    use App\Enum\OrderStatus;
    use Vivace\Twig\Status\StatusClassRendererInterface;

    final class OrderStatusRenderer implements StatusClassRendererInterface
    {
        public function handlesObject(object $object, ?string $statusName = null): bool
        {
            return $object instanceof Order;
        }

        public function getStatusClass(object $object, ?string $statusName = null, string $default = ''): string
        {
            \assert($object instanceof Order);

            return match ($object->getStatus()) {
                OrderStatus::Pending => 'warning',
                OrderStatus::Shipped => 'success',
                OrderStatus::Cancelled => 'danger',
                default => $default,
            };
        }
    }

``$statusName`` is the first argument of the filter. Use it when an object has
more than one status, such as the payment and the delivery of an order.

Registering the Renderer
------------------------

The filter runs in the service ``vivace.twig.status_runtime``. It asks its
renderers in the order they were added, and the first one that handles the
object returns the class. Add your renderer with a method call on that service:

.. code-block:: yaml

    # config/services.yaml
    services:
        # ...

        vivace.twig.status_runtime:
            class: Vivace\Twig\Extension\StatusRuntime
            tags: ['twig.runtime']
            calls:
                - [addStatusService, ['@App\Twig\OrderStatusRenderer']]

This definition replaces the one of the bundle, so list all your renderers in
it.

Using the Filter
----------------

The filter takes the object, the name of the status (default ``null``) and the
class to return when no renderer handles the object (default ``''``):

.. code-block:: html+twig

    {# templates/order/show.html.twig #}
    <span class="badge bg-{{ order|vivace_status_class(null, 'secondary') }}">
        {{ order.status.value }}
    </span>

    <span class="badge bg-{{ order|vivace_status_class('payment', 'secondary') }}">
        {{ order.paymentStatus.value }}
    </span>
