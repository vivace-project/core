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

namespace Vivace\AdminORMBundle\Tests\App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Item
{
    #[ORM\Column(type: Types::DECIMAL, precision: 2)]
    private string $offeredPrice;

    public function __construct(
        #[ORM\Id]
        #[ORM\ManyToOne(targetEntity: Command::class)]
        private Command $command,
        #[ORM\Id]
        #[ORM\ManyToOne(targetEntity: Product::class)]
        private Product $product,
    ) {
        $this->offeredPrice = $product->getCurrentPrice();
    }

    public function getCommand(): Command
    {
        return $this->command;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function getOfferedPrice(): string
    {
        return $this->offeredPrice;
    }
}
