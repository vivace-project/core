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

namespace Vivace\AdminORMBundle\Filter;

use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Vivace\AdminBundle\Filter\Model\FilterData;
use Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface;
use Vivace\Form\Type\BooleanType;

final class NullFilter extends Filter
{
    public function filter(ProxyQueryInterface $query, string $alias, string $field, FilterData $data): void
    {
        if (!$data->hasValue()) {
            return;
        }

        $isYes = BooleanType::TYPE_YES === (int) $data->getValue();
        $isNo = BooleanType::TYPE_NO === (int) $data->getValue();

        $inverse = $this->getOption('inverse', false);
        \assert(\is_bool($inverse));

        if (!$inverse && $isYes || $inverse && $isNo) {
            $this->applyWhere(
                $query,
                $query->getQueryBuilder()->expr()->isNull(\sprintf('%s.%s', $alias, $field))
            );
        } else {
            $this->applyWhere(
                $query,
                $query->getQueryBuilder()->expr()->isNotNull(\sprintf('%s.%s', $alias, $field))
            );
        }
    }

    public function getDefaultOptions(): array
    {
        return [
            'field_type' => BooleanType::class,
            'operator_type' => HiddenType::class,
            'operator_options' => [],
            'inverse' => false,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getFormOptions(): array
    {
        return [
            'field_type' => $this->getFieldType(),
            'field_options' => $this->getFieldOptions(),
            'operator_type' => $this->getOption('operator_type'),
            'operator_options' => $this->getOption('operator_options'),
            'label' => $this->getLabel(),
        ];
    }
}
