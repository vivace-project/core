Inline Validation
=================

Symfony's validation is declared on classes, properties and getters, and a rule
of your own needs a constraint and a validator class. For rules that depend on
the state of an object, such as "a shipped order needs a tracking number", the
inline validation is shorter: a method of a service checks the object with an
*error element* that runs Symfony's constraints on its properties and adds
violations of its own.

Writing the Validation
----------------------

The method receives a ``Vivace\Form\Validator\ErrorElement`` and the object::

    // src/Validator/OrderValidator.php
    namespace App\Validator;

    use App\Entity\Order;
    use App\Enum\OrderStatus;
    use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
    use Vivace\Form\Validator\ErrorElement;

    #[Autoconfigure(public: true)]
    final class OrderValidator
    {
        public function validate(ErrorElement $errorElement, Order $order): void
        {
            if (OrderStatus::Shipped === $order->getStatus()) {
                $errorElement
                    ->with('shippedAt')
                        ->assertNotNull()
                    ->end()
                    ->with('trackingNumber')
                        ->assertNotBlank()
                        ->assertLength(['max' => 40])
                    ->end();
            }

            if (null !== $order->getShippedAt() && $order->getShippedAt() < $order->getOrderDate()) {
                $errorElement
                    ->with('shippedAt')
                        ->addViolation('The order cannot ship before it was ordered.')
                    ->end();
            }
        }
    }

The service must be public, because the validator fetches it from the
container by its ID; the ``#[Autoconfigure(public: true)]`` attribute does
that.

Using the Validation
--------------------

Add the class constraint ``Vivace\Form\Validator\Constraints\InlineConstraint``
to the class, with the service ID and the method:

.. code-block:: yaml

    # config/validator/validation.yaml
    App\Entity\Order:
        constraints:
            - Vivace\Form\Validator\Constraints\InlineConstraint:
                service: App\Validator\OrderValidator
                method: validate

In PHP, add it in the static ``loadValidatorMetadata()`` method of the class::

    // src/Entity/Order.php
    use App\Validator\OrderValidator;
    use Symfony\Component\Validator\Mapping\ClassMetadata;
    use Vivace\Form\Validator\Constraints\InlineConstraint;

    public static function loadValidatorMetadata(ClassMetadata $metadata): void
    {
        $metadata->addConstraint(new InlineConstraint(service: OrderValidator::class, method: 'validate'));
    }

The constraint cannot be used as a PHP attribute.

From now on, every validation of an ``Order`` calls the method, also the
validation of a form. A violation for a property appears at the field of that
property, a violation outside of ``with()`` at the form as a whole.

.. note::

    The validator caches the constraints of a class, and a cached constraint
    can only refer to the service by its ID. If you create the constraint in
    PHP with an object or a closure as ``service`` or ``method``, it cannot be
    cached: attach it again on each request and set the option
    ``serializingWarning`` to ``true`` to confirm that, otherwise the
    constraint throws an exception.

The Error Element
-----------------

``with($property)``
    Selects a property, with a property path of the PropertyAccess component
    (``customer.email``, ``settings[url]``). Calls of ``with()`` can be nested;
    ``end()`` returns to the previous level.

``assert*($options)``
    Validates the selected property with the Symfony constraint of the same
    name: ``assertNotBlank()`` uses ``NotBlank``, ``assertLength(['max' =>
    40])`` uses ``Length`` with the named argument ``max``. The method name can
    be any constraint of ``Symfony\Component\Validator\Constraints``.

``addConstraint($constraint)``
    Validates the selected property with a constraint object, also one of your
    own: ``addConstraint(new Length(max: 40))``.

``addViolation($message, $parameters = [], $value = null, $translationDomain = 'validators')``
    Adds a violation for the selected property. The message is translated in
    the given domain, with the parameters::

        // src/Validator/OrderValidator.php
        $errorElement
            ->with('items')
                ->addViolation('order.too_many_items', ['%max%' => 50], null, 'messages')
            ->end();

``getSubject()``
    Returns the validated object.

``getErrors()``
    Returns the violations that ``addViolation()`` added, as arrays of message,
    parameters and value.

Validation groups apply as usual: the constraints run in the group in which the
inline constraint is validated.
