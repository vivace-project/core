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

use Doctrine\Common\Collections\Collection;
use Vivace\AdminBundle\Filter\Model\FilterData;
use Vivace\AdminBundle\Form\Type\ModelAutocompleteType;
use Vivace\AdminBundle\Form\Type\Operator\EqualOperatorType;
use Vivace\AdminORMBundle\Datagrid\ProxyQueryInterface;

/**
 * NEXT_MAJOR: Remove this filter.
 *
 * @deprecated since vivace-project/admin-orm-bundle version 4.1 and will be removed in 5.0.
 *             use the ModelFilter instead with the option `'field_type' => ModelAutocompleteType::class`
 */
final class ModelAutocompleteFilter extends Filter
{
    public function filter(ProxyQueryInterface $query, string $alias, string $field, FilterData $data): void
    {
        if (!$data->hasValue()) {
            return;
        }

        $value = $data->getValue();

        if ($value instanceof Collection) {
            $data = $data->changeValue($value->toArray());
        }

        if (\is_array($data->getValue())) {
            $this->handleMultiple($query, $alias, $data);
        } else {
            $this->handleModel($query, $alias, $data);
        }
    }

    public function getDefaultOptions(): array
    {
        return [
            'field_name' => false,
            'field_type' => ModelAutocompleteType::class,
            'field_options' => [],
            'operator_type' => EqualOperatorType::class,
            'operator_options' => [],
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

    /**
     * For the record, the $alias value is provided by the association method (and the entity join method)
     *  so the field value is not used here.
     *
     * @param ProxyQueryInterface<object> $query
     */
    protected function handleMultiple(ProxyQueryInterface $query, string $alias, FilterData $data): void
    {
        if (0 === \count($data->getValue())) {
            return;
        }

        $parameterName = $this->getNewParameterName($query);

        if ($data->isType(EqualOperatorType::TYPE_NOT_EQUAL)) {
            $this->applyWhere($query, $query->getQueryBuilder()->expr()->notIn($alias, ':'.$parameterName));
        } else {
            $this->applyWhere($query, $query->getQueryBuilder()->expr()->in($alias, ':'.$parameterName));
        }

        $query->getQueryBuilder()->setParameter($parameterName, $data->getValue());
    }

    protected function association(ProxyQueryInterface $query, FilterData $data): array
    {
        $associationMappings = $this->getParentAssociationMappings();
        $associationMappings[] = $this->getAssociationMapping();
        $alias = $query->entityJoin($associationMappings);

        return [$alias, ''];
    }

    /**
     * @param ProxyQueryInterface<object> $query
     */
    private function handleModel(ProxyQueryInterface $query, string $alias, FilterData $data): void
    {
        $parameterName = $this->getNewParameterName($query);

        if ($data->isType(EqualOperatorType::TYPE_NOT_EQUAL)) {
            $this->applyWhere($query, \sprintf('%s != :%s', $alias, $parameterName));
        } else {
            $this->applyWhere($query, \sprintf('%s = :%s', $alias, $parameterName));
        }

        $query->getQueryBuilder()->setParameter($parameterName, $data->getValue());
    }
}
