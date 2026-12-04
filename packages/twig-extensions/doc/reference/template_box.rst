Template Box
============

The ``vivace_template_box`` tag shows a box with the name of the template it is
in. It helps you find the template behind a part of a page while you develop
and has no effect in production.

.. code-block:: html+twig

    {# templates/order/_summary.html.twig #}
    {% vivace_template_box %}

    {# with your own title #}
    {% vivace_template_box 'Order summary' %}

In debug mode (``kernel.debug``), the tag renders an info alert with the title
(default "Template information") and the sentence "This file can be found in
``order/_summary.html.twig``." Without debug mode, it renders nothing.

The title must be a plain string; expressions and variables do not work. The
tag copies it into the compiled PHP code of the template without escaping it,
so keep double quotes, ``$`` and backslashes out of the title: they can break
the template or change the text. HTML in the title is output as it is.

The box uses the alert classes of Bootstrap (``alert alert-info``).
