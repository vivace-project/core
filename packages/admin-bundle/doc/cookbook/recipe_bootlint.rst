Bootlint
========

`Bootlint`_ is a linter for HTML that uses Bootstrap 3, the version of the
admin's own layout. It finds common mistakes, such as columns outside a row.
It helps when you write templates for the admin, for example field templates
or a layout of your own.

Turn it on in the configuration of your development environment:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    when@dev:
        vivace_admin:
            options:
                use_bootlint: true

The layout then loads Bootlint from a CDN and runs it on every page. Open the
console of your browser to see its findings.

.. caution::

    Bootlint loads its script from a third-party server
    (``maxcdn.bootstrapcdn.com``). Never turn it on in production.

.. note::

    ``vivace-project/adminlte-theme-bundle`` uses Bootstrap 5, which Bootlint
    does not know; ``use_bootlint`` has no effect there.

.. _`Bootlint`: https://github.com/twbs/bootlint
