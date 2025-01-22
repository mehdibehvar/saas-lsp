<?php

namespace App\Models;

use App\Models\Contracts\BaseModelContract;
use App\Models\Traits\CustomRelations;
use App\Services\EntitiesMapService;
use Hashids\Hashids;
use Illuminate\Database\ClassMorphViolationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read ?string $hash_id
 */
abstract class BaseModel extends Model implements BaseModelContract
{
    use CustomRelations;

    public array $protectedFields = [];

    protected function asJson($value)
    {
        return json_encode(
            $value,
            JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_UNICODE
        );
    }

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
}
