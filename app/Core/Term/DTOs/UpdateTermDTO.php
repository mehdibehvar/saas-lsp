<?php

declare(strict_types=1);

namespace App\Core\Term\DTOs;

class UpdateTermDTO extends CreateTermDTO
{
    private int $id;

    public function __construct(
        int $id,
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
        parent::__construct(
            $nameEn,
            $nameFa,
            $type,
            $module,
            $uniqueId,
            $content,
            $parentId,
            $slug,
            $isFeatured,
            $cache
        );
        $this->id = $id;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function toArray(): array
    {
        $parentArray = parent::toArray();
        unset($parentArray['uniqueId']);
        return array_merge(
            $parentArray,
            ['id' => $this->id]
        );
    }
}
