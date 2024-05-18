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

    private ?int $personaID;

    private HookStatus $status;

    private ?string $description;

    private ?string $shortDescription;

//    private ?string $file;
//
//    private ?string $banner;

    private array $tags;

    private array $categories;

    private int $mainCategory;

    private array $inputs;

    private array $conditions;

    private ?string $uniqueId = null;

    public static function fromRequest(Request $request): self
    {
        $hookDto               = new self();
        $hookDto->titleFa      = $request->get('title_fa');
        $hookDto->titleEn      = $request->get('title_en');
        $hookDto->slug         = $request->get('slug');
        $hookDto->personaID    = (int)$request->get('persona_id') != 0 ? (int)$request->get('persona_id') : null;
        $hookDto->status       = HookStatus::from($request->get('status'));
        $hookDto->description  = $request->get('description');
        $hookDto->shortDescription  = $request->get('short_description');
//        $hookDto->file         = $request->get('file');
//        $hookDto->banner       = $request->get('banner');
        $hookDto->tags         = $request->get('tags', []);
        $hookDto->categories   = $request->get('categories', []);
        $hookDto->mainCategory = (int) $request->get('main_category');
        $hookDto->uniqueId     = $request->get('unique_id');

        $requiredLogin = !is_null($request->get('login_required'));
        $fullNameField = $request->has('full_name-field') ? $hookDto->extractField($request->get('full_name-field')) : [];
        $emailField    = $request->has('email-field') ? $hookDto->extractField($request->get('email-field')) : [];
        $mobileField   = $request->has('mobile-field') ? $hookDto->extractField($request->get('mobile-field')) : [];

        $hookDto->conditions = [
            'required_login'     => $requiredLogin,
            'hook_download_type' => $request->get('hook_download_type'),
        ];

        $hookDto->inputs = [
            'full_name' => [
                'label'  => $fullNameField['label'] ?? '',
                'type'   => $fullNameField['type']   ?? '',
                'name'   => 'full_name',
                'active' => !empty($fullNameField),
                'class'  => $fullNameField['class'] ?? '',
            ],
            'mobile' => [
                'label'  => $mobileField['label'] ?? '',
                'type'   => $mobileField['type']   ?? '',
                'name'   => 'mobile',
                'active' => !empty($mobileField),
                'class'  => $mobileField['class'] ?? '',
            ],
            'email' => [
                'label'  => $emailField['label'] ?? '',
                'type'   => $emailField['type']   ?? '',
                'name'   => 'email',
                'active' => !empty($emailField),
                'class'  => $emailField['class'] ?? '',
            ],
        ];

        return $hookDto;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(string $shortDescription): self
    {
        $this->shortDescription = $shortDescription;

        return $this;
    }

    public function setInputs(array $inputs): self
    {
        $this->inputs = $inputs;

        return $this;
    }

    public function getInputs(): array
    {
        return $this->inputs;
    }

    public function setConditions(array $conditions): self
    {
        $this->conditions = $conditions;

        return $this;
    }

    public function getConditions(): array
    {
        return $this->conditions;
    }

    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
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

    public function getPersonaID(): ?int
    {
        return $this->personaID;
    }

    public function setPersonaIDs(int $personaID): self
    {
        $this->personaID = $personaID;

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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

//    public function getFile(): ?string
//    {
//        return $this->file;
//    }
//
//    public function setFile(?File $file): self
//    {
//        $this->file = $file;
//
//        return $this;
//    }
//
//    public function getBanner(): ?string
//    {
//        return $this->banner;
//    }
//
//    public function setBanner(?File $banner): self
//    {
//        $this->banner = $banner;
//
//        return $this;
//    }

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

    public function getRequiredLogin(): bool
    {
        return $this->requiredLogin;
    }

    public function setRequiredLogin(bool $requiredLogin): self
    {
        $this->requiredLogin = $requiredLogin;

        return $this;
    }

    private function extractField(string $field): array
    {
        $attributes = explode(',', $field);

        $data = [];

        foreach ($attributes as $attribute) {
            $explodedAttribute           = explode(':', $attribute);
            $data[$explodedAttribute[0]] = $explodedAttribute[1];
        }

        return $data;
    }
}
