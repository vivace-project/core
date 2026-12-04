jQuery UI
=========

The admin's own layout uses jQuery and, of `jQuery UI`_, only the sortable
widget (for sortable choice fields and collections). Its script ``app.js``
makes jQuery available as the global variables ``jQuery`` and ``$``.

Adding Another jQuery UI Widget
-------------------------------

To use another widget in your own scripts, build them with Webpack Encore and
tell Encore to use the global jQuery of the admin instead of bundling a
second copy. A second jQuery would not know the plugins of the first one:

.. code-block:: javascript

    // webpack.config.js
    const Encore = require('@symfony/webpack-encore');

    Encore
        .setOutputPath('public/build/')
        .setPublicPath('/build')
        .addExternals({ jquery: 'jQuery' })
        .addEntry('admin', './assets/admin.js');

    module.exports = Encore.getWebpackConfig();

Then import the widgets you need:

.. code-block:: javascript

    // assets/admin.js
    import $ from 'jquery';

    import 'jquery-ui/ui/widget';
    import 'jquery-ui/ui/widgets/draggable';

    $('.my-draggable').draggable();

Add the built script to the pages of the admin. It must run after the admin's
script, which ``extra_javascripts`` ensures:

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        assets:
            extra_javascripts:
                - build/admin.js

.. note::

    ``vivace-project/adminlte-theme-bundle`` has no jQuery: it replaces the
    admin's scripts with its own on Bootstrap 5 and Stimulus, and sortable
    fields use SortableJS. jQuery UI widgets do not work there; register
    Stimulus controllers on the theme's Stimulus application instead
    (``window.vivaceApplication``).

.. _`jQuery UI`: https://jqueryui.com/
