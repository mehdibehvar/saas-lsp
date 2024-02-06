<?php

namespace App\Core\Brand\DTOs;

use Illuminate\Http\Request;

class BrandServiceDTO
{
    private string $nameFa;
    private string $nameEn;
    private string $slug;
    private bool $isMain;
    private int $order;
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
        $self->order = $request->get('order');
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

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): self
    {
        $this->logo = $logo;

        return $this;
    }

    public function getOrder(): int
    {
        return $this->order;
    }

    public function setOrder(int $order): self
    {
        $this->order = $order;

        return $this;
    }
}
