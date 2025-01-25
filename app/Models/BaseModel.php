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

namespace App\Models;

use App\Models\Contracts\BaseModelContract;
use App\Models\Traits\CustomRelations;
use App\Services\EntitiesMapService;
use Hashids\Hashids;
use Illuminate\Database\ClassMorphViolationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * @property ?string $hash_id
 */
abstract class BaseModel extends Model implements BaseModelContract
{
    use CustomRelations;

    public array $protectedFields = [];

    public function hashId(): Attribute
    {
        return new Attribute(
            get: function (): ?string {
                $id = $this->getAttribute('id');
                if (null === $id) {
                    return null;
                }
                $service = new Hashids(config('hashid.global.salt'), 5);

                return $service->encode($id);
            },
        );
    }

    public function getMorphClass(): string
    {
        try {
            return parent::getMorphClass();
        } catch (ClassMorphViolationException $exception) {
            EntitiesMapService::enforceMorphMap();

            return $this->getTable();
        }
    }

    protected function getArrayableAppends()
    {
        $this->appends = array_merge($this->appends, ['hash_id']);

        return parent::getArrayableAppends();
    }

    protected function asJson($value)
    {
        return json_encode(
            $value,
            JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_UNICODE
        );
    }
}
