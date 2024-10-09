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

namespace App\Core\BPMS\Http\Transformers;

use App\Http\Resources\BaseResourceTransformer;
use Illuminate\Support\Collection;

class DedicatedOwnerTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $dedicatedOwners = [];

        foreach ($this->resource as $data) {
            $owners = $this->extractOwners($data);
            $item   = $data->first();

            $dedicatedOwners[] = [
                'entity_title' => $item->entity->title ?? $item->entity->title_fa ?? $item->entity->name_fa ?? 'نامشخص',
                'entity_type'  => $item->entity_type,
                'entity_id'    => $item->entity_id,
                'owners'       => $owners,
            ];
        }

        return $dedicatedOwners;
    }

    private function extractOwners(Collection $data): array
    {
        return $data->map(static function ($item) {
            return [
                'id'   => $item->user_id,
                'name' => $item->workflowOrdination->user?->full_name,
            ];
        })->toArray();
    }
}
