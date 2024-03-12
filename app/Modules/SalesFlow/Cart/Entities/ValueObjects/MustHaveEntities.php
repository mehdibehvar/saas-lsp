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

    public function toSelectOptions(): array
    {
        $data = [];
        foreach ($this->entities() as $entityType => $entityIds) {
            /** @var Collection $entities */
            $entities = match ($entityType) {
                (new LmsProduct())->getMorphClass() => LmsProduct::query()->select(['id', 'title'])
                    ->whereIn('id', $entityIds)->get(['title', 'id']),
                (new HLMSCourse())->getMorphClass() => HLMSCourse::query()->select(['id', 'name_fa as title'])
                    ->whereIn('id', $entityIds)->get(['title', 'id']),
                (new SurveyItem())->getMorphClass() => SurveyItem::query()->select(['id', 'title'])
                    ->where('type', '=', SurveyItemType::Payment->value)
                    ->whereIn('id', $entityIds)->get(['title', 'id']),
                (new ShopProduct())->getMorphClass() => ShopProduct::query()->select(['id', 'title_fa as title'])
                    ->whereIn('id', $entityIds)->get(['title', 'id']),
            };
            $subTitle = match ($entityType) {
                (new LmsProduct())->getMorphClass() => 'دوره آموزشی',
                (new HLMSCourse())->getMorphClass() => 'دوره آموزشی HLMS',
                (new SurveyItem())->getMorphClass() => 'پرسشنامه',
                (new ShopProduct())->getMorphClass() => 'محصول فروشگاه',
            };
            foreach ($entityIds as $entityId) {
                $entity = $entities->where('id', '=', $entityId)->first();
                if ($entity === null) {
                    continue;
                }
                $data["{$entityType},{$entityId}"] = "{$subTitle} > {$entity->title}";
            }
        }

        return $data;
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
