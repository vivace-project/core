Profiler
========

VivaceBlockBundle adds a panel to the Symfony profiler. The web debug toolbar
shows the number of blocks rendered on the page, split into containers and
other blocks, and the number of block events. The panel "Blocks" lists:

* the block events of the page, with the name of the event, the listeners and
  the blocks they added;
* each rendered block with its name, type, memory use and rendering time;
* the container blocks, with the same data.

An asterisk next to "Blocks" in the menu of the profiler means that the page
dispatched block events, see :doc:`Events </reference/events>`.

The bundle measures the blocks with Symfony's Stopwatch component
(``symfony/stopwatch``), which the profiler uses as well. Without it, the panel
stays empty.

Configuration
-------------

.. code-block:: yaml

    # config/packages/vivace_block.yaml
    vivace_block:
        profiler:
            enabled: '%kernel.debug%'
            template: '@VivaceBlock/Profiler/block.html.twig'

``enabled`` set to ``false`` removes the panel. ``template`` is the template
of the toolbar item and the panel.

.. note::

    In this version, the default ``'%kernel.debug%'`` is not resolved, so the
    panel is registered in every environment unless you set ``enabled``
    yourself. It only appears where the Symfony profiler runs. To register it
    only in debug mode, set the value in your configuration, where Symfony
    resolves the parameter:

    .. code-block:: yaml

        # config/packages/vivace_block.yaml
        vivace_block:
            profiler:
                enabled: '%kernel.debug%'
