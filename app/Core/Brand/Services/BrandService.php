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

namespace App\Core\Brand\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Brand\DTOs\BrandServiceDTO;
use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Exceptions\Business\BrandApplicationException;
use App\Core\Brand\Repositories\BrandContactInfoRepository;
use App\Core\Brand\Repositories\BrandRepository;

class BrandService
{
    public function __construct(
        private BrandServiceDTO $brandServiceDTO,
        private BrandRepository $brandRepository,
        private BrandContactInfoRepository $contactInfoRepo,
    ) {}

    public function save(): Brand
    {
        if ($this->brandServiceDTO->getBrandId()) {
            return $this->update();
        }

        return $this->create();
    }

    private function create(): Brand
    {
        $this->validateSlug();
        $this->validateOrder();

        $data  = $this->prepareData();
        $brand = $this->brandRepository->create($data);
        $logo  = $this->saveLogo($brand);
        if ($logo) {
            $brand = $this->brandRepository->update([
                'logo' => $logo->url,
            ], $brand->id);
        }

        $this->insertOrUpdateBrandContactInfo($this->brandServiceDTO->getBrandContactInfo(), $brand);

        return $brand;
    }

    private function update(): Brand
    {
        /** @var Brand $brand * */
        $brand = $this->findBrand();

        $this->validateSlug();
        $this->validateMainBrand();
        $this->validateOrder();

        $brandData = $this->prepareData($brand);
        $this->brandRepository->update($brandData, $brand->id);
        $logo = $this->saveLogo($brand);
        if ($logo) {
            $brand = $this->brandRepository->update([
                'logo' => $logo->url,
            ], $brand->id);
        }

        $this->insertOrUpdateBrandContactInfo($this->brandServiceDTO->getBrandContactInfo(), $brand);

        return $brand;
    }

    private function saveLogo(Brand $brand): ?Attachment
    {
        if (!$this->brandServiceDTO->getLogo()) {
            return null;
        }

        $fileData                = json_decode($this->brandServiceDTO->getLogo(), true);
        $fileData['entity_type'] = $brand->getMorphClass();
        $fileData['entity_id']   = $brand->getKey();

        return Attachment::createOrUpdate($fileData, $brand->name_en);
    }

    private function prepareData(Brand $brand = null): array
    {
        return [
            'name_fa'     => $this->brandServiceDTO->getNameFa()          ?? $brand?->name_fa,
            'name_en'     => $this->brandServiceDTO->getNameEn()          ?? $brand?->name_en,
            'slug'        => $this->brandServiceDTO->getSlug()               ?? $brand?->slug,
            'description' => $this->brandServiceDTO->getDescription() ?? $brand?->descriptipn,
            'is_main'     => $this->brandServiceDTO->isMain()             ?? $brand?->is_main,
            'order'       => $this->brandServiceDTO->getOrder()             ?? $brand?->order,
        ];
    }

    private function checkIfIsMainBrandExists(): bool
    {
        return $this->brandRepository->findByField('is_main', true)->isNotEmpty();
    }

    private function checkIfSlugExists(string $slug): bool
    {
        return $this->brandRepository
            ->findByField('slug', $slug)
            ->where('id','!=', $this->brandServiceDTO->getBrandId())
            ->isNotEmpty();
    }

    private function checkIfBrandWithSameOrderExists(int $order): bool
    {
        return $this->brandRepository
            ->findByField('order', $order)
            ->where('id','!=', $this->brandServiceDTO->getBrandId())
            ->isNotEmpty();
    }

    private function findBrand(): Brand
    {
        $brand = $this->brandRepository
            ->where('id', '=', (string) $this->brandServiceDTO->getBrandId())
            ->first()
        ;

        if (!$brand) {
            throw BrandApplicationException::brandNotFound();
        }

        return $brand;
    }

    private function validateSlug(): void
    {
        if ($this->checkIfSlugExists($this->brandServiceDTO->getSlug())) {
            throw BrandApplicationException::brandSlugExists();
        }
    }

    private function validateMainBrand(): void
    {
        if ($this->brandServiceDTO->isMain() && $this->checkIfIsMainBrandExists()) {
            throw BrandApplicationException::onlyOneBrandCanBeMain();
        }
    }

    private function validateOrder(): void
    {
        if ($this->checkIfBrandWithSameOrderExists($this->brandServiceDTO->getOrder())) {
            throw BrandApplicationException::brandWithSameOrderExists();
        }
    }

    private function insertOrUpdateBrandContactInfo(array $contactInfos, Brand $brand): bool
    {
        $contactInfos = collect($contactInfos);

        $oldContactInfos = $contactInfos->whereNotNull('id')->all();
        $newContactInfos = $contactInfos->whereNull('id')->all();

        foreach ($oldContactInfos as $item){
            $id = $item['id'];
            unset($item['id']);
            $this->contactInfoRepo->update($item, $id);
        }

        foreach ($newContactInfos as $item){
            $item['brand_id'] = $brand->id;
            $this->contactInfoRepo->create($item);
        }

        return true;
    }
}
