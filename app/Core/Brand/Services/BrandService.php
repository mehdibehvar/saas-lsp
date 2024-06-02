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

use App\Core\Attachment\DTOs\UploadedFileDTO;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Repositories\AttachmentRepository;
use App\Core\Brand\DTOs\BrandUpdateOrCreateDTO;
use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Exceptions\Business\BrandApplicationException;
use App\Core\Brand\Repositories\BrandContactInfoRepository;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;

class BrandService
{
    private ?int $userId = null;

    public function __construct(
        private BrandUpdateOrCreateDTO $brandServiceDTO,
        private BrandRepository $brandRepository,
        private BrandContactInfoRepository $contactInfoRepo,
        private AttachmentRepository $attachmentRepository
    ) {
    }

    public function save(): Brand
    {
        if ($this->brandServiceDTO->getBrandId()) {
            return $this->update();
        }

        return $this->create();
    }

    public function setUserId(int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    private function create(): Brand
    {
        $this->validateSlug();
        $this->validateOrder();
        $this->validateBrandInfoOrders($this->brandServiceDTO->getBrandContactInfo());

        $data  = $this->prepareData();
        $brand = $this->brandRepository->create($data);
        if ($brand->is_main) {
            $this->updateOtherBrandIsMainToFalse($brand);
        }
//        $logo = $this->saveLogo($brand);
//        if ($logo) {
//            $brand = $this->brandRepository
//                ->newQuery()
//                ->update([
//                    'logo' => $logo->url,
//                ], $brand->id)
//            ;
//        }

        $this->insertOrUpdateBrandContactInfo($this->brandServiceDTO->getBrandContactInfo(), $brand);
        $this->insertOrUpdateBrandSupervisors($this->brandServiceDTO->getSupervisors(), $brand);

        if ($this->brandServiceDTO->getUniqueId()) {
            $mediaService = resolve(MediaService::class);
            $mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $this->brandServiceDTO->getUniqueId(),
                entityId: $brand->id,
                entityType: 'core_brands'
            ));
        }

        return $brand;
    }

    private function update(): Brand
    {
        /** @var Brand $brand * */
        $brand = $this->findBrand();

        $this->validateSlug();
        $this->validateOrder();
        $this->validateBrandInfoOrders($this->brandServiceDTO->getBrandContactInfo());

        $brandData = $this->prepareData($brand);
        $brand     = $this->brandRepository->update($brandData, $brand->id);
        if ($brand->is_main) {
            $this->updateOtherBrandIsMainToFalse($brand);
        }
//        $logo = $this->saveLogo($brand);
//        if ($logo) {
//            $brand = $this->brandRepository
//                ->newQuery()
//                ->update([
//                    'logo' => $logo->url,
//                ], $brand->id)
//            ;
//        }

        $this->insertOrUpdateBrandContactInfo($this->brandServiceDTO->getBrandContactInfo(), $brand);
        $this->insertOrUpdateBrandSupervisors($this->brandServiceDTO->getSupervisors(), $brand);

        return $brand;
    }

//    private function saveLogo(Brand $brand): ?Attachment
//    {
//        if (!$this->brandServiceDTO->getLogo()) {
//            return null;
//        }
//
//        if (!$this->getUserId()) {
//            throw BrandApplicationException::userIdIsRequired();
//        }
//
//        $fileData     = json_decode($this->brandServiceDTO->getLogo(), true);
//        $uploadedFile = new UploadedFileDTO($fileData, $this->getUserId());
//        $uploadedFile
//            ->setTitle($brand->name_en)
//            ->setEntityType($brand->getMorphClass())
//            ->setEntityId($brand->getKey())
//        ;
//
//        return $this->attachmentRepository->updateOrCreate($uploadedFile->toArray());
//    }

    private function prepareData(?Brand $brand = null): array
    {
        return [
            'name_fa'     => $this->brandServiceDTO->getNameFa()      ?? $brand?->name_fa,
            'name_en'     => $this->brandServiceDTO->getNameEn()      ?? $brand?->name_en,
            'slug'        => $this->brandServiceDTO->getSlug()        ?? $brand?->slug,
            'description' => $this->brandServiceDTO->getDescription() ?? $brand?->descriptipn,
            'is_main'     => $this->brandServiceDTO->isMain()         ?? $brand?->is_main,
            'order'       => $this->brandServiceDTO->getOrder()       ?? $brand?->order,
            'parent_id'   => $this->brandServiceDTO->getParentId(),
            'city_id'     => $this->brandServiceDTO->getCityId(),
        ];
    }

    private function updateOtherBrandIsMainToFalse(Brand $brand): bool
    {
        if (!$brand->is_main) {
            return false;
        }

        $this->brandRepository
            ->newQuery()
            ->where('id', $brand->id, '!=')
            ->updateAll([
                'is_main' => 0,
            ])
        ;

        return true;
    }

    private function checkIfSlugExists(string $slug): bool
    {
        return $this->brandRepository
            ->findByField('slug', $slug)
            ->where('id', '!=', $this->brandServiceDTO->getBrandId())
            ->isNotEmpty()
        ;
    }

    private function checkIfBrandWithSameOrderExists(int $order): bool
    {
        return $this->brandRepository
            ->findByField('order', $order)
            ->where('id', '!=', $this->brandServiceDTO->getBrandId())
            ->isNotEmpty()
        ;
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

    private function validateOrder(): void
    {
        if ($this->checkIfBrandWithSameOrderExists($this->brandServiceDTO->getOrder())) {
            throw BrandApplicationException::brandWithSameOrderExists();
        }
    }

    private function validateBrandInfoOrders(array $contactInfos): void
    {
        $duplicateOrders = collect($contactInfos)->pluck('order')->duplicates()->isNotEmpty();
        if ($duplicateOrders) {
            throw BrandApplicationException::brandInfosWithDuplicateOrdersAreNotAllowed();
        }
    }

    private function insertOrUpdateBrandContactInfo(array $contactInfos, Brand $brand): void
    {
        $contactInfos = collect($contactInfos);

        $oldContactInfos = $contactInfos->whereNotNull('id')->all();
        $newContactInfos = $contactInfos->whereNull('id')->all();

        foreach ($oldContactInfos as $item) {
            $brandContactId = $item['id'];
            unset($item['id']);
            $this->contactInfoRepo->update($item, $brandContactId);
        }

        foreach ($newContactInfos as $item) {
            $item['brand_id'] = $brand->id;
            $this->contactInfoRepo->create($item);
        }
    }

    private function insertOrUpdateBrandSupervisors(array $supervisors, Brand $brand): void
    {
        $brand->supervisors()->delete();
        $brand->supervisors()->createMany($supervisors);
    }
}
