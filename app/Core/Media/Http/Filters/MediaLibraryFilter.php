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

namespace App\Core\Media\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use Illuminate\Database\Eloquent\Builder;

class MediaLibraryFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = MediaLibrary::query()
            ->with(['model', 'user'])
        ;
    }

    public function collectionName(?MediaCollectionEnum $collectionName = null): static
    {
        if (!$collectionName) {
            return $this;
        }

        $this->query->when($collectionName, static function (Builder $query) use ($collectionName): void {
            $query->where('collection_name', '=', $collectionName->value);
        });

        return $this;
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, static function (Builder $query) use ($searchKey): void {
            $query->where(static function (Builder $query) use ($searchKey): void {
                $query->where('id', '=', $searchKey)
                    ->orWhere('title', 'LIKE', "%{$searchKey}%")
                    ->orWhere('original_name', 'LIKE', "%{$searchKey}%")
                ;
            });
        });

        return $this;
    }
}
