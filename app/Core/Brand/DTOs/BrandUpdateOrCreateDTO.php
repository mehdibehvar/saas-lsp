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

namespace App\Core\Brand\DTOs;

use App\Core\Brand\Enums\ContactInfoType;
use Illuminate\Http\Request;

class BrandUpdateOrCreateDTO
{
    private string $nameFa;

    private string $nameEn;

    private string $slug;

    private bool $isMain;

    private int $order;

    private array $brandContactInfo = [];

    private array $supervisors = [];

    private ?string $description;

//    private ?string $logo;

    private ?string $parentId;

    private ?string $cityId;

    private ?int $brandId = null;

    private ?string $uniqueId;

    public static function fromRequest(Request $request): self
    {
        $self                   = new self();
        $self->nameFa           = $request->get('name_fa');
        $self->nameEn           = $request->get('name_en');
        $self->slug             = $request->get('slug');
        $self->isMain           = (bool) $request->get('isMain');
        $self->description      = $request->get('description');
        $self->order            = (int) $request->get('order');
//        $self->logo             = $request->get('logo');
        $self->parentId         = $request->get('parent_id',null);
        $self->cityId           = $request->get('city_id',null);
        $self->brandContactInfo = $self->convertBrandContactInfo($request);
        $self->supervisors      = $request->get('supervisors') ?? [];
        $self->uniqueId         = $request->get('unique_id');

        return $self;
    }

    public function setBrandId(int $brandId): self
    {
        $this->brandId = $brandId;

        return $this;
    }

    public function getBrandId(): ?int
    {
        return $this->brandId;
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

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function isMain(): bool
    {
        return $this->isMain;
    }

    public function setIsMain(bool $isMain): self
    {
        $this->isMain = $isMain;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

//    public function getLogo(): ?string
//    {
//        return $this->logo;
//    }

//    public function setLogo(string $logo): self
//    {
//        $this->logo = $logo;
//
//        return $this;
//    }

    public function getOrder(): int
    {
        return $this->order;
    }

    public function setOrder(int $order): self
    {
        $this->order = $order;

        return $this;
    }

    public function getBrandContactInfo(): array
    {
        return $this->brandContactInfo;
    }

    public function setBrandContactInfo(array $brandContactInfo): self
    {
        $this->brandContactInfo = $brandContactInfo;

        return $this;
    }

    public function getSupervisors(): array
    {
        return $this->supervisors;
    }

    public function setSupervisors(array $supervisors): self
    {
        $this->supervisors = $supervisors;

        return $this;
    }

    public function getParentId(): ?string
    {
        return $this->parentId;
    }

    public function setParentId(string $parentId): self
    {
        $this->parentId = $parentId;

        return $this;
    }

    public function getCityId(): ?string
    {
        return $this->cityId;
    }

    public function setCityId(string $cityId): self
    {
        $this->cityId = $cityId;

        return $this;
    }

    private function convertBrandContactInfo(Request $request): array
    {
        $convertedInfos = [];
        foreach ($request->all() as $key => $item) {
            $type = $this->getContactType($key);
            if (!$type) {
                continue;
            }

            $data = [
                'type'        => $type->value,
                'title'       => $type->toPersian(),
                'description' => $item['description'],
                'value'       => $item['value'],
                'order'       => (int) $item['order'],
            ];

            !isset($item['contact_id']) ?: $data['id'] = $item['contact_id'];

            $convertedInfos[] = $data;
        }

        return $convertedInfos;
    }

    private function getContactType(string $requestKey): ?ContactInfoType
    {
        if (!str_contains($requestKey, '-')) {
            return null;
        }

        $contactType = explode('-', $requestKey)[0];
        $type        = ContactInfoType::fromName($contactType);
        if (!$type) {
            return null;
        }

        return $type;
    }

    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
    }
}
