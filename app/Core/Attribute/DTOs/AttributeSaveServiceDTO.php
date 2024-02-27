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

namespace App\Core\Attribute\DTOs;

use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Attribute\Enums\AttributeType;
use Illuminate\Http\Request;

class AttributeSaveServiceDTO
{
    private string $nameFa;

    private string $nameEn;

    private int $sortOrder;

    private array $categories;

    private AttributeType $attributeType;

    private AttributeEntity $attributeEntity;

    private AttributeTemplate $attributeTemplate;

    private bool $isFilterable = false;

    private bool $isActive = false;

    private bool $isImportant = false;

    private bool $isEffectiveAtPrice = false;

    private ?string $icon = null;

    private ?int $attributeId = null;

    public static function fromRequest(Request $request): self
    {
        $self                     = new self();
        $self->nameFa             = $request->get('name_fa');
        $self->nameEn             = $request->get('name_en');
        $self->isFilterable       = (bool) $request->get('is_filterable', false);
        $self->isActive           = (bool) $request->get('is_active', false);
        $self->isImportant        = (bool) $request->get('is_important', false);
        $self->isEffectiveAtPrice = (bool) $request->get('is_effective_at_price', false);
        $self->sortOrder          = (int) $request->get('sort_order');
        $self->icon               = $request->get('icon');
        $self->categories         = $request->get('categories', []);
        $self->attributeType      = AttributeType::from($request->get('attribute_type'));
        $self->attributeEntity    = AttributeEntity::from($request->get('attribute_entity'));
        $self->attributeTemplate  = AttributeTemplate::from($request->get('attribute_template'));

        return $self;
    }

    public function getNameFa(): string
    {
        return $this->nameFa;
    }

    public function setNameFa(string $nameFa): self
    {
        $this->nameFa = $nameFa;

        return $this;
    }

    public function getNameEn(): string
    {
        return $this->nameEn;
    }

    public function setNameEn(string $nameEn): self
    {
        $this->nameEn = $nameEn;

        return $this;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function setSortOrder(int $sortOrder): self
    {
        $this->sortOrder = $sortOrder;

        return $this;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function setCategories(array $categories): self
    {
        $this->categories = $categories;

        return $this;
    }

    public function getAttributeType(): AttributeType
    {
        return $this->attributeType;
    }

    public function setAttributeType(AttributeType $attributeType): self
    {
        $this->attributeType = $attributeType;

        return $this;
    }

    public function getAttributeEntity(): AttributeEntity
    {
        return $this->attributeEntity;
    }

    public function setAttributeEntity(AttributeEntity $attributeEntity): self
    {
        $this->attributeEntity = $attributeEntity;

        return $this;
    }

    public function getAttributeTemplate(): AttributeTemplate
    {
        return $this->attributeTemplate;
    }

    public function setAttributeTemplate(AttributeTemplate $attributeTemplate): self
    {
        $this->attributeTemplate = $attributeTemplate;

        return $this;
    }

    public function isFilterable(): bool
    {
        return $this->isFilterable;
    }

    public function setIsFilterable(bool $isFilterable): self
    {
        $this->isFilterable = $isFilterable;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function isImportant(): bool
    {
        return $this->isImportant;
    }

    public function setIsImportant(bool $isImportant): self
    {
        $this->isImportant = $isImportant;

        return $this;
    }

    public function isEffectiveAtPrice(): bool
    {
        return $this->isEffectiveAtPrice;
    }

    public function setIsEffectiveAtPrice(bool $isEffectiveAtPrice): self
    {
        $this->isEffectiveAtPrice = $isEffectiveAtPrice;

        return $this;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function setIcon(string $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function getAttributeId(): ?int
    {
        return $this->attributeId;
    }

    public function setAttributeId(int $attributeId): self
    {
        $this->attributeId = $attributeId;

        return $this;
    }
}
