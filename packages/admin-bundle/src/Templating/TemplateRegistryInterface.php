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

namespace Vivace\AdminBundle\Templating;

use Vivace\AdminBundle\FieldDescription\FieldDescriptionInterface;

/**
 * @author Timo Bakx <timobakx@gmail.com>
 */
interface TemplateRegistryInterface
{
    /**
     * @internal
     */
    public const SHOW_TEMPLATES = [
        FieldDescriptionInterface::TYPE_ARRAY => '@VivaceAdmin/CRUD/show_array.html.twig',
        FieldDescriptionInterface::TYPE_BOOLEAN => '@VivaceAdmin/CRUD/show_boolean.html.twig',
        FieldDescriptionInterface::TYPE_DATE => '@VivaceAdmin/CRUD/show_date.html.twig',
        FieldDescriptionInterface::TYPE_TIME => '@VivaceAdmin/CRUD/show_time.html.twig',
        FieldDescriptionInterface::TYPE_DATETIME => '@VivaceAdmin/CRUD/show_datetime.html.twig',
        FieldDescriptionInterface::TYPE_EMAIL => '@VivaceAdmin/CRUD/show_email.html.twig',
        FieldDescriptionInterface::TYPE_ENUM => '@VivaceAdmin/CRUD/show_enum.html.twig',
        FieldDescriptionInterface::TYPE_TRANS => '@VivaceAdmin/CRUD/show_trans.html.twig',
        FieldDescriptionInterface::TYPE_STRING => '@VivaceAdmin/CRUD/base_show_field.html.twig',
        FieldDescriptionInterface::TYPE_INTEGER => '@VivaceAdmin/CRUD/base_show_field.html.twig',
        FieldDescriptionInterface::TYPE_FLOAT => '@VivaceAdmin/CRUD/base_show_field.html.twig',
        FieldDescriptionInterface::TYPE_CURRENCY => '@VivaceAdmin/CRUD/show_currency.html.twig',
        FieldDescriptionInterface::TYPE_PERCENT => '@VivaceAdmin/CRUD/show_percent.html.twig',
        FieldDescriptionInterface::TYPE_CHOICE => '@VivaceAdmin/CRUD/show_choice.html.twig',
        FieldDescriptionInterface::TYPE_URL => '@VivaceAdmin/CRUD/show_url.html.twig',
        FieldDescriptionInterface::TYPE_HTML => '@VivaceAdmin/CRUD/show_html.html.twig',
        FieldDescriptionInterface::TYPE_MANY_TO_MANY => '@VivaceAdmin/CRUD/Association/show_many_to_many.html.twig',
        FieldDescriptionInterface::TYPE_MANY_TO_ONE => '@VivaceAdmin/CRUD/Association/show_many_to_one.html.twig',
        FieldDescriptionInterface::TYPE_ONE_TO_MANY => '@VivaceAdmin/CRUD/Association/show_one_to_many.html.twig',
        FieldDescriptionInterface::TYPE_ONE_TO_ONE => '@VivaceAdmin/CRUD/Association/show_one_to_one.html.twig',
    ];

    /**
     * @internal
     */
    public const LIST_TEMPLATES = [
        FieldDescriptionInterface::TYPE_ARRAY => '@VivaceAdmin/CRUD/list_array.html.twig',
        FieldDescriptionInterface::TYPE_BOOLEAN => '@VivaceAdmin/CRUD/list_boolean.html.twig',
        FieldDescriptionInterface::TYPE_DATE => '@VivaceAdmin/CRUD/list_date.html.twig',
        FieldDescriptionInterface::TYPE_TIME => '@VivaceAdmin/CRUD/list_time.html.twig',
        FieldDescriptionInterface::TYPE_DATETIME => '@VivaceAdmin/CRUD/list_datetime.html.twig',
        FieldDescriptionInterface::TYPE_TEXTAREA => '@VivaceAdmin/CRUD/list_string.html.twig',
        FieldDescriptionInterface::TYPE_EMAIL => '@VivaceAdmin/CRUD/list_email.html.twig',
        FieldDescriptionInterface::TYPE_ENUM => '@VivaceAdmin/CRUD/list_enum.html.twig',
        FieldDescriptionInterface::TYPE_TRANS => '@VivaceAdmin/CRUD/list_trans.html.twig',
        FieldDescriptionInterface::TYPE_STRING => '@VivaceAdmin/CRUD/list_string.html.twig',
        FieldDescriptionInterface::TYPE_INTEGER => '@VivaceAdmin/CRUD/list_string.html.twig',
        FieldDescriptionInterface::TYPE_FLOAT => '@VivaceAdmin/CRUD/list_string.html.twig',
        FieldDescriptionInterface::TYPE_IDENTIFIER => '@VivaceAdmin/CRUD/list_string.html.twig',
        FieldDescriptionInterface::TYPE_CURRENCY => '@VivaceAdmin/CRUD/list_currency.html.twig',
        FieldDescriptionInterface::TYPE_PERCENT => '@VivaceAdmin/CRUD/list_percent.html.twig',
        FieldDescriptionInterface::TYPE_CHOICE => '@VivaceAdmin/CRUD/list_choice.html.twig',
        FieldDescriptionInterface::TYPE_URL => '@VivaceAdmin/CRUD/list_url.html.twig',
        FieldDescriptionInterface::TYPE_HTML => '@VivaceAdmin/CRUD/list_html.html.twig',
        FieldDescriptionInterface::TYPE_MANY_TO_MANY => '@VivaceAdmin/CRUD/Association/list_many_to_many.html.twig',
        FieldDescriptionInterface::TYPE_MANY_TO_ONE => '@VivaceAdmin/CRUD/Association/list_many_to_one.html.twig',
        FieldDescriptionInterface::TYPE_ONE_TO_MANY => '@VivaceAdmin/CRUD/Association/list_one_to_many.html.twig',
        FieldDescriptionInterface::TYPE_ONE_TO_ONE => '@VivaceAdmin/CRUD/Association/list_one_to_one.html.twig',
    ];

    /**
     * @return array<string, string> 'name' => 'file_path.html.twig'
     */
    public function getTemplates(): array;

    public function getTemplate(string $name): string;

    public function hasTemplate(string $name): bool;
}
