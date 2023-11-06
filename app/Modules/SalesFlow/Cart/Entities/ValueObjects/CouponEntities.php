<?php

namespace App\Modules\SalesFlow\Cart\Entities\ValueObjects;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Collection;

class CouponEntities
{
    /* Construct name */
    public static function normalized(?array $data): self
    {
        if (is_null($data)) {
            return self::empty();
        }

        $result = [];
        foreach ($data as $entity) {
            [$entityType, $entityId] = explode(',', $entity);
            $result[$entityType][] = $entityId;
        }

        return new self($result);
    }

    /* Construct name */
    public static function empty(): self
    {
        return new self([]);
    }

    public function __construct(private array $entities)
    {
    }

    public function haveUserEntities(User $user): bool
    {
        if ($this->isEmpty()) {
            return true;
        }

        foreach ($this->entities() as $table => $ids) {
            if (!$ids) {
                continue;
            }

            if (!in_array($table, EntitiesMap::allTableName())) {
                continue;
            }

            if (!Enrollment::query()
                ->where('user_id', '=', $user->id)
                ->whereIn('entity_id', $ids)
                ->where('entity_type', $table)
                ->where('is_active', '=', true)
                ->exists()) {
                return false;
            }
        }

        return true;
    }

    public function isApplicableCartEntities(Cart $cart): bool
    {
        if ($this->isEmpty()) {
            return true;
        }

        foreach ($this->entities() as $table => $ids) {
            if (!$ids) {
                continue;
            }

            if (!in_array($table, EntitiesMap::allTableName())) {
                continue;
            }

            if (!$cart->items()
                ->where('entity_type', '=', $table)
                ->whereIn('entity_id', $ids)
                ->exists()) {
                return false;
            }
        }

        return true;
    }

    public function toSelectOptions(): array
    {
        $data = [];
        foreach ($this->entities() as $entityType => $entityIds) {
            /* @var Collection $entities */
            $entities = match ($entityType) {
                (new LmsProduct)->getMorphClass() => LmsProduct::query()->select(['id', 'title'])
                    ->whereIn('id', $entityIds)->get(['title', 'id']),
                (new HLMSCourse)->getMorphClass() => HLMSCourse::query()->select(['id', 'name_fa as title'])
                    ->whereIn('id', $entityIds)->get(['title', 'id']),
                (new SurveyItem)->getMorphClass() => SurveyItem::query()->select(['id', 'title'])
                    ->where('type', '=', SurveyItemType::Payment->value)
                    ->whereIn('id', $entityIds)->get(['title', 'id']),
                (new ShopProduct)->getMorphClass() => ShopProduct::query()->select(['id', 'title_fa as title'])
                    ->whereIn('id', $entityIds)->get(['title', 'id']),
            };
            $subTitle = match ($entityType) {
                (new LmsProduct)->getMorphClass() => 'دوره آموزشی',
                (new HLMSCourse)->getMorphClass() => 'دوره آموزشی HLMS',
                (new SurveyItem)->getMorphClass() => 'پرسشنامه',
                (new ShopProduct)->getMorphClass() => 'محصول فروشگاه',
            };
            foreach ($entityIds as $entityId) {
                $entity = $entities->where('id', '=', $entityId)->first();
                if (is_null($entity)) {
                    continue;
                }
                $data["$entityType,$entityId"] = "$subTitle > $entity->title";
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
            if (is_array($ids) && !empty($ids)) {
                return false;
            }
        }

        return true;
    }

    public function entities(): array
    {
        return $this->entities ?? [];
    }
}
