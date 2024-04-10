<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Entities\ValueObjects;

use App\Exceptions\LSPInvalidData;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Collection;

class MustHaveEntities
{
    public function __construct(
        private array $entities
    ) {
    }

    /* Construct name */
    public static function fromArray(?array $data): self
    {
        if ($data === null) {
            return self::empty();
        }

        $result = [];
        foreach ($data as $entity) {
            [$entityType, $entityId] = explode(',', $entity);
            if (! in_array($entityType, self::validEntityTypes(), true)) {
                throw new LSPInvalidData('پارامتر ارسال شده معتبر نمی باشد.');
            }
            $result[$entityType][] = $entityId;
        }

        return new self($result);
    }

    /* Construct name */
    public static function empty(): self
    {
        return new self([]);
    }

    public function isEmpty(): bool
    {
        if (empty($this->entities())) {
            return true;
        }

        foreach ($this->entities() as $ids) {
            if (is_array($ids) && ! empty($ids)) {
                return false;
            }
        }

        return true;
    }

    public function entities(): array
    {
        return $this->entities ?? [];
    }

    protected static function validEntityTypes(): array
    {
        return [
            (new LmsProduct())->getMorphClass(),
            (new HLMSCourse())->getMorphClass(),
            (new SurveyItem())->getMorphClass(),
            (new ShopProduct())->getMorphClass(),
        ];
    }
}
