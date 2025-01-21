<?php

declare(strict_types=1);

namespace App\Core\Term\DTOs;

use App\Core\General\Utilities\OrNull;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;

class CreateTermDTO
{
    private string $nameEn;
    private string $nameFa;
    private string $type;
    private string $module;
    private ?string $uniqueId = null;
    private ?string $content = null;
    private ?int $parentId = null;
    private ?string $slug = null;
    private bool $isFeatured = false;
    private ?array $cache = null;

    public function __construct(
        string $nameEn,
        string $nameFa,
        string $type,
        string $module,
        ?string $uniqueId = null,
        ?string $content = null,
        ?int $parentId = null,
        ?string $slug = null,
        bool $isFeatured = false,
        ?array $cache = null
    ) {
        $this->nameEn = $nameEn;
        $this->nameFa = $nameFa;
        $this->type = $type;
        $this->module = $module;
        $this->uniqueId = $uniqueId;
        $this->content = $content;
        $this->parentId = $parentId;
        $this->slug = $slug;
        $this->isFeatured = $isFeatured;
        $this->cache = $cache;
    }

    public function getNameEn(): string
    {
        return $this->nameEn;
    }

    public function getNameFa(): string
    {
        return $this->nameFa;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getModule(): string
    {
        return $this->module;
    }

    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function isFeatured(): bool
    {
        return $this->isFeatured;
    }

    public function getCache(): ?array
    {
        return $this->cache;
    }

    public function toArray(): array
    {
        return [
            'name_en' => $this->nameEn,
            'name_fa' => $this->nameFa,
            'type' => $this->type,
            'module' => $this->module,
            'content' => $this->content,
            'parent_id' => $this->parentId,
            'slug' => $this->slug,
            'is_featured' => $this->isFeatured,
            'cache' => $this->cache,
        ];
    }
}
