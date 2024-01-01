<?php

namespace App\Modules\CMS\DTOs;

use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HookDTO
{
    private string $titleFa;
    private string $titleEn;
    private string $slug;
    private array $personaIDs;
    private HookStatus $status;
    private string $description;
    private ?File $file;
    private ?File $banner;
    private array $tags;
    private array $categories;
    private array $mainCategory;

    public static function fromRequest(Request $request): self
    {
        $hookDto = new self();
        $hookDto->titleFa = $request->get('title_fa');
        $hookDto->titleEn = $request->get('title_en');
        $hookDto->slug = $request->get('slug');
        $hookDto->personaIDs = $request->get('persona_ids');
        $hookDto->status = HookStatus::from($request->get('status'));
        $hookDto->description = $request->get('status');
        $hookDto->file = $request->get('file');
        $hookDto->banner = $request->get('banner');
        $hookDto->tags = $request->get('tags', []);
        $hookDto->categories = $request->get('categories', []);
        $hookDto->mainCategory = $request->get('main_category');

        return $hookDto;
    }

    public function getTitleFa(): string
    {
        return $this->titleFa;
    }

    public function setTitleFa(string $titleFa): void
    {
        $this->titleFa = $titleFa;
    }

    public function getTitleEn(): string
    {
        return $this->titleEn;
    }

    public function setTitleEn(string $titleEn): void
    {
        $this->titleEn = $titleEn;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function getPersonaIDs(): array
    {
        return $this->personaIDs;
    }

    public function setPersonaIDs(array $personaIDs): void
    {
        $this->personaIDs = $personaIDs;
    }

    public function getStatus(): HookStatus
    {
        return $this->status;
    }

    public function setStatus(HookStatus $status): void
    {
        $this->status = $status;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getFile(): ?File
    {
        return $this->file;
    }

    public function setFile(?File $file): void
    {
        $this->file = $file;
    }

    public function getBanner(): ?File
    {
        return $this->banner;
    }

    public function setBanner(?File $banner): void
    {
        $this->banner = $banner;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function setTags(array $tags): void
    {
        $this->tags = $tags;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function setCategories(array $categories): void
    {
        $this->categories = $categories;
    }

    public function getMainCategory(): array
    {
        return $this->mainCategory;
    }

    public function setMainCategory(array $mainCategory): void
    {
        $this->mainCategory = $mainCategory;
    }
}
