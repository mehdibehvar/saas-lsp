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

namespace App\Core\Attribute\Services;

use App\Core\Attribute\DTOs\AttributeSaveServiceDTO;
use App\Core\Attribute\Entities\Attribute;
use App\Core\Attribute\Exceptions\Business\AttributeApplicationException;
use App\Core\Attribute\Repositories\AttributeRepository;
use App\Core\Term\Entities\Term;
use App\Core\Term\Repositories\TermRepository;

class AttributeSaveService
{
    public function __construct(
        private AttributeSaveServiceDTO $serviceDTO,
        private AttributeRepository $attributeRepository,
        private TermRepository $termRepository
    ) {}

    public function save(): Attribute
    {
        $this->checkEffectiveInPriceInCategory();

        if ($this->serviceDTO->getAttributeId()) {
            return $this->update();
        }

        return $this->create();
    }

    private function create(): Attribute
    {
        $data = $this->prepareData();

        $attribute = $this->attributeRepository->create($data);

        $this->termRepository->syncTerms($attribute, [], $this->serviceDTO->getCategories());

        return $attribute;
    }

    private function update(): Attribute
    {
        /** @var Attribute $attribute * */
        $attribute = $this->attributeRepository->find($this->serviceDTO->getAttributeId());
        if (!$attribute) {
            throw AttributeApplicationException::attributeDoesNotExist();
        }

        $data = $this->prepareData();

        $attribute = $this->attributeRepository->update($data, $attribute->id);

        $this->termRepository->syncTerms($attribute, [], $this->serviceDTO->getCategories());

        return $attribute;
    }

    private function prepareData(): array
    {
        return [
            'name_fa'               => $this->serviceDTO->getNameFa(),
            'name_en'               => $this->serviceDTO->getNameEn(),
            'is_filterable'         => $this->serviceDTO->isFilterable(),
            'is_active'             => $this->serviceDTO->isActive(),
            'is_important'          => $this->serviceDTO->isImportant(),
            'is_effective_in_price' => $this->serviceDTO->isEffectiveAtPrice(),
            'sort_order'            => $this->serviceDTO->getSortOrder(),
            'icon'                  => $this->serviceDTO->getIcon(),
            'type'                  => $this->serviceDTO->getAttributeType(),
            'entity'                => $this->serviceDTO->getAttributeEntity(),
            'template'              => $this->serviceDTO->getAttributeTemplate()->value,
        ];
    }

    private function checkEffectiveInPriceInCategory(): bool
    {
        if (!$this->serviceDTO->isEffectiveAtPrice()) {
            return false;
        }

        foreach ($this->serviceDTO->getCategories() as $categoryId) {
            $categoryName = Term::query()->find($categoryId)->name_fa;

            $existingAttrCount = Attribute::query()
                ->where('is_effective_in_price', true)
                ->whereHas('categories', static function ($q) use ($categoryId): void {
                    $q->where('term_id', $categoryId);
                })
                ->when($this->serviceDTO->getAttributeId(), function ($query): void {
                    $query->where('id', '!=', $this->serviceDTO->getAttributeId());
                })
                ->count()
            ;

            if ($existingAttrCount > 0) {
                throw AttributeApplicationException::effectiveAtPriceOfCategoryExists($categoryName);
            }
        }

        return false;
    }
}
