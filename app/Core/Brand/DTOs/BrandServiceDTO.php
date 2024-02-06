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
    private ?int $hookId = null;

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


    public function setHookId(int $hookId): self
    {
        $this->hookId = $hookId;

        return $this;
    }

    public function getHookId(): ?int
    {
        return $this->hookId;
    }
}
