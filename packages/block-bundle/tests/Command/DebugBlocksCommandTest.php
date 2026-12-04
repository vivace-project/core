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

namespace Vivace\BlockBundle\Tests\Command;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Twig\Environment;
use Vivace\BlockBundle\Block\BlockServiceManagerInterface;
use Vivace\BlockBundle\Block\Service\AbstractBlockService;
use Vivace\BlockBundle\Block\Service\EditableBlockService;
use Vivace\BlockBundle\Command\DebugBlocksCommand;
use Vivace\BlockBundle\Form\Mapper\FormMapper;
use Vivace\BlockBundle\Meta\Metadata;
use Vivace\BlockBundle\Meta\MetadataInterface;
use Vivace\BlockBundle\Model\BlockInterface;
use Vivace\Form\Validator\ErrorElement;

/**
 * @author Javier Spagnoletti <phansys@gmail.com>
 */
final class DebugBlocksCommandTest extends TestCase
{
    private Application $application;

    protected function setUp(): void
    {
        $this->application = new Application();

        $blockManager = static::createStub(BlockServiceManagerInterface::class);
        $blockManager
            ->method('getServices')
            ->willReturn([]);

        /** @phpstan-ignore function.alreadyNarrowedType */
        $method = method_exists($this->application, 'addCommand') ? 'addCommand' : 'add';
        /* @phpstan-ignore method.notFound,method.dynamicName */
        $this->application->{$method}(new DebugBlocksCommand($blockManager));
    }

    protected function tearDown(): void
    {
        unset($this->application);
    }

    public function testExecuteWithAlias(): void
    {
        $command = $this->application->find('debug:vivace:block');
        $commandTester = new CommandTester($command);
        $commandTester->execute(['command' => 'debug:vivace:block']);

        static::assertSame("done!\n", $commandTester->getDisplay());
    }

    #[Group('legacy')]
    public function testDebugBlocks(): void
    {
        $this->application = new Application();
        $twig = static::createStub(Environment::class);

        $blockManager = static::createStub(BlockServiceManagerInterface::class);
        $blockManager
            ->method('getServices')
            ->willReturn([
                'test.without_options' => new class($twig) extends AbstractBlockService {
                },
                'test.with_simple_option' => new class($twig) extends AbstractBlockService {
                    public function configureSettings(OptionsResolver $resolver): void
                    {
                        $resolver->setDefault('limit', 150);
                        $resolver->setAllowedTypes('limit', 'int');
                    }
                },
                'test.with_required_option' => new class($twig) extends AbstractBlockService {
                    public function configureSettings(OptionsResolver $resolver): void
                    {
                        $resolver->setRequired('limit');
                        $resolver->setAllowedTypes('limit', 'int');
                    }
                },
                'test.with_metadata' => new class($twig) extends AbstractBlockService implements EditableBlockService {
                    public function configureEditForm(FormMapper $form, BlockInterface $block): void
                    {
                    }

                    public function configureCreateForm(FormMapper $form, BlockInterface $block): void
                    {
                    }

                    public function validate(ErrorElement $errorElement, BlockInterface $block): void
                    {
                    }

                    public function getMetadata(): MetadataInterface
                    {
                        return new Metadata('My block title');
                    }
                },
            ]);

        /** @phpstan-ignore function.alreadyNarrowedType */
        $method = method_exists($this->application, 'addCommand') ? 'addCommand' : 'add';
        /* @phpstan-ignore method.notFound,method.dynamicName */
        $this->application->{$method}(new DebugBlocksCommand($blockManager));

        $command = $this->application->find('debug:vivace:block');
        $commandTester = new CommandTester($command);
        $commandTester->execute(['command' => 'debug:vivace:block']);

        $expected = <<<EOF

            >> test.without_options

            >> test.with_simple_option
                limit                         150

            >> test.with_required_option
                limit

            >> test.with_metadata (My block title)
            done!

            EOF;

        static::assertSame($expected, $commandTester->getDisplay());
    }
}
