<?php

namespace App\Core\Brand\DTOs;

use Illuminate\Http\Request;

class BrandServiceDTO
{
    private string $nameFa;
    private string $nameEn;
    private string $slug;
    private bool $isMain;
    private ?string $description;
    private ?string $logo;
    private ?int $brandId = null;

    public static function fromRequest(Request $request): self
    {
        $self = new self();

        $self->nameFa = $request->get('name_fa');
        $self->nameEn = $request->get('name_en');
        $self->slug = $request->get('slug');
        $self->isMain = $request->get('is_main', false);
        $self->description = $request->get('description');
        $self->logo = $request->get('logo');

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

    public function setNameFa(string $nameFa): void
    {
        $this->nameFa = $nameFa;
    }

    public function getNameEn(): string
    {
        return $this->nameEn;
    }

    public function setNameEn(string $nameEn): void
    {
        $this->nameEn = $nameEn;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function isMain(): bool
    {
        return $this->isMain;
    }

    public function setIsMain(bool $isMain): void
    {
        $this->isMain = $isMain;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): void
    {
        $this->logo = $logo;
    }
}
