<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Attribute\Http\Resources\Web;

use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Attribute\Enums\AttributeType;
use App\Http\Resources\BaseResourceTransformer;
use Illuminate\Database\Eloquent\Collection;

class AttributeListResourceTransformer extends BaseResourceTransformer
{
    private ?Collection $categories = null;

    public function transform(): array
    {
        return [
            'attributes'      => $this->resource,
            'attribute-types' => [
                'persian-list' => AttributeType::persianList(),
                'cases'        => AttributeType::cases(),
            ],
            'attribute-entities' => [
                'persian-list' => AttributeEntity::persianList(),
                'cases'        => AttributeEntity::cases(),
            ],
            'attribute-templates' => [
                'persian-list' => AttributeTemplate::persianList(),
                'cases'        => AttributeTemplate::cases(),
            ],
            'categories' => $this->getCategories(),
            'page-title' => [
                'header' => sprintf('%s ها', $this->pageTitle()),
                'common' => $this->pageTitle(),
            ],
        ];
    }

    public function getCategories(): ?Collection
    {
        return $this->categories;
    }

    public function setCategories(?Collection $categories): self
    {
        $this->categories = $categories;

        return $this;
    }

    private function pageTitle(): string
    {
        $requestTemplate = $this->request->get('template', AttributeTemplate::Attribute);

        return AttributeTemplate::Additive->value === $requestTemplate
            ? AttributeTemplate::Additive->toPersian()
            : AttributeTemplate::Attribute->toPersian();
    }
}
