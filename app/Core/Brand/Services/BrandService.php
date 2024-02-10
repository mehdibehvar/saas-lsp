<?php

declare(strict_types=1);

namespace App\Core\Brand\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Brand\DTOs\BrandServiceDTO;
use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Exceptions\Business\BrandApplicationException;
use App\Core\Brand\Repositories\BrandRepository;

class BrandService
{
    public function __construct(
        private BrandServiceDTO $brandServiceDTO,
        private BrandRepository $brandRepository
    ) {
    }

    public function save(): Brand
    {
        if ($this->brandServiceDTO->getBrandId()) {
            return $this->update();
        }

        return $this->create();
    }

    private function update(): Brand
    {
        /** @var Brand $brand * */
        $brand = $this->brandRepository
            ->where('id', '=', (string) $this->brandServiceDTO->getBrandId())
            ->first();

        if (!$brand) {
            throw BrandApplicationException::brandNotFound();
        }

        if($this->checkIfSlugExists($this->brandServiceDTO->getSlug())){
            throw BrandApplicationException::brandSlugExists();
        }

        if($this->brandServiceDTO->isMain() && $this->checkIfIsMainBrandExists()){
            throw BrandApplicationException::onlyOneBrandCanBeMain();
        }

        if($this->checkIfBrandWithSameOrderExists($this->brandServiceDTO->getOrder())){
            throw BrandApplicationException::brandWithSameOrderExists();
        }

        $brandData = $this->prepareData($brand);
        $this->brandRepository->update($brandData, $brand->id);
        $logo = $this->saveLogo($brand);
        if ($logo) {
            $this->brandRepository->update([
                'logo' => $logo->url,
            ], $brand->id);
        }

        $brand->refresh();

        return $brand;
    }

    private function create(): Brand
    {
        /** @var Brand $brand * */
        if ($this->checkIfSlugExists($this->brandServiceDTO->getSlug())) {
            throw BrandApplicationException::brandSlugExists();
        }

        if ($this->checkIfBrandWithSameOrderExists($this->brandServiceDTO->getOrder())) {
            throw BrandApplicationException::brandWithSameOrderExists();
        }

        $data = $this->prepareData();
        $brand = $this->brandRepository->create($data);
        $logo = $this->saveLogo($brand);
        if ($logo) {
            $this->brandRepository->update([
                'logo' => $logo->url,
            ], $brand->id);
        }

        $brand->refresh();

        return $brand;
    }

    private function saveLogo(Brand $brand): ?Attachment
    {
        if (! $this->brandServiceDTO->getLogo()) {
            return null;
        }

        $fileData = json_decode($this->brandServiceDTO->getLogo(), true);
        $fileData['entity_type'] = (new Brand())->getMorphClass();
        $fileData['entity_id'] = $brand->getKey();

        return Attachment::createOrUpdate($fileData, $brand->name_en);
    }

    private function prepareData(Brand $brand = null): array
    {
        return [
            'name_fa' => $this->brandServiceDTO->getNameFa() ?? $brand?->name_fa,
            'name_en' => $this->brandServiceDTO->getNameEn() ?? $brand?->name_en,
            'slug' => $this->brandServiceDTO->getSlug() ?? $brand?->slug,
            'description' => $this->brandServiceDTO->getDescription() ?? $brand?->descriptipn,
            'is_main' => $this->brandServiceDTO->isMain() ?? $brand?->is_main,
            'order' => $this->brandServiceDTO->getOrder() ?? $brand?->order,
        ];
    }

    private function checkIfIsMainBrandExists(): bool
    {
        return $this->brandRepository->findByField('is_main', true)->isNotEmpty();
    }

    private function checkIfSlugExists(string $slug): bool
    {
        return $this->brandRepository->findByField('slug', $slug)->isNotEmpty();
    }

    private function checkIfBrandWithSameOrderExists(int $order): bool
    {
        return $this->brandRepository->findByField('order', $order)->isNotEmpty();
    }
}
