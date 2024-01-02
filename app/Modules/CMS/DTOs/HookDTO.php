<?php

namespace App\Modules\CMS\DTOs;

use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HookDTO
{
    private ?int $hookId = null;
    private string $titleFa;
    private string $titleEn;
    private string $slug;
    private array $personaIDs;
    private HookStatus $status;
    private string $description;
    private ?string $file;
    private ?string $banner;
    private array $tags;
    private array $categories;
    private int $mainCategory;

    public static function fromRequest(Request $request): self
    {
        $hookDto = new self();
        $hookDto->titleFa = $request->get('title_fa');
        $hookDto->titleEn = $request->get('title_en');
        $hookDto->slug = $request->get('slug');
        $hookDto->personaIDs = $request->get('persona_ids');
        $hookDto->status = HookStatus::from($request->get('status'));
        $hookDto->description = $request->get('description');
        $hookDto->file = $request->get('file');
        $hookDto->banner = $request->get('banner');
        $hookDto->tags = $request->get('tags', []);
        $hookDto->categories = $request->get('categories', []);
        $hookDto->mainCategory = $request->get('main_category');

        return $hookDto;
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

    public function getTitleFa(): string
    {
        return $this->titleFa;
    }

    public function setTitleFa(string $titleFa): self
    {
        $this->titleFa = $titleFa;

        return $this;
    }

    public function getTitleEn(): string
    {
        return $this->titleEn;
    }

    public function setTitleEn(string $titleEn): self
    {
        $this->titleEn = $titleEn;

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

    public function getPersonaIDs(): array
    {
        return $this->personaIDs;
    }

    public function setPersonaIDs(array $personaIDs): self
    {
        $this->personaIDs = $personaIDs;

        return $this;
    }

    public function getStatus(): HookStatus
    {
        return $this->status;
    }

    public function setStatus(HookStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getFile(): ?string
    {
        return $this->file;
    }

    public function setFile(?File $file): self
    {
        $this->file = $file;

        return $this;
    }

    public function getBanner(): ?string
    {
        return $this->banner;
    }

    public function setBanner(?File $banner): self
    {
        $this->banner = $banner;

        return $this;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function setTags(array $tags): self
    {
        $this->tags = $tags;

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

    public function getMainCategory(): int
    {
        return $this->mainCategory;
    }

    public function setMainCategory(int $mainCategory): self
    {
        $this->mainCategory = $mainCategory;

        return $this;
    }
}
