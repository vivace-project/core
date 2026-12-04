Testing
=======

Testing the Rendering of Form Widgets
-------------------------------------

``Vivace\Form\Test\AbstractWidgetTestCase`` is a base class for PHPUnit tests
that render the widget of a form type with Twig. It extends Symfony's
``TypeTestCase`` (see `How to Unit Test your Forms`_), so ``$this->factory``
creates the forms, and adds a Twig environment with Symfony's
``form_div_layout.html.twig`` theme::

    // tests/Form/Type/RatingTypeTest.php
    namespace App\Tests\Form\Type;

    use App\Form\Type\RatingType;
    use Vivace\Form\Test\AbstractWidgetTestCase;

    final class RatingTypeTest extends AbstractWidgetTestCase
    {
        public function testMaximumIsRendered(): void
        {
            $form = $this->factory->create(RatingType::class, null, ['max' => 10]);

            $html = $this->renderWidget($form->createView());

            self::assertStringContainsString('max="10"', $this->cleanHtmlWhitespace($html));
        }
    }

The class provides these methods:

``renderWidget(FormView $view, array $vars = [])``
    Renders the widget of a form view and returns the HTML.

``cleanHtmlWhitespace(string $html)``
    Removes the whitespace around the text between tags, which makes the HTML
    easier to compare.

``cleanHtmlAttributeWhitespace(string $html)``
    Removes the whitespace inside the tags.

``getRenderer()``
    Returns the form renderer.

The Twig environment uses ``strict_variables`` and a translator that returns
``[trans]key[/trans]`` instead of a translation, so a test can check the
translation keys. To render with other templates, override
``getTemplatePaths()`` (the directories of the templates),
``getRenderingEngine()`` (the form themes) or ``getEnvironment()``.

.. _`How to Unit Test your Forms`: https://symfony.com/doc/current/form/unit_testing.html
