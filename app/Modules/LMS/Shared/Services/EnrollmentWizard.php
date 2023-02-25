<?php

namespace App\Modules\LMS\Shared\Services;

use App\Core\Access\Facades\AccessService;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Entities\UserItem\UserItem;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use stdClass;

class EnrollmentWizard
{
    private ?Subscription $enrollment;
    private Product $product;
    private int $userId;
    private $stats;
    private $chapters;
    private array $userItems;
    private int $lastItemOrderPosition;

    public static function fromEnrollment(Subscription $enrollment): self
    {
        $obj = new self();
        $obj->enrollment = $enrollment;
        $obj->product = $enrollment->product;
        $obj->user_id = $enrollment->user_id;
        $obj->init();

        return $obj;
    }

    public static function fromUserAndProduct(int $userId, Product $product): self
    {
        $obj = new self();
        $obj->enrollment = null;
        $obj->product = $product;
        $obj->userId = $userId;
        $obj->init();

        return $obj;
    }

    public function getChaptersWithLogs()
    {
        return $this->chapters;
    }

    public function getStats()
    {
        return $this->stats;
    }

    public function init()
    {
        $this->initUserItems();
        $this->initStats();
        $this->initLastItemOrderPosition();
        $itemsWithLogs = collect([]);
        foreach ($this->product->chapters["roots"] as $chapter) {
            $chapterItems = null;
            if (isset($this->product->chapters[$chapter->id])) {
                $chapterItems = $this->product->chapters[$chapter->id]->map(function (ProductItem $productItem) {
                    $rich_item = clone $productItem;
                    $rich_item->log = $this->getUserItem($productItem);
                    $rich_item->has_access = $this->hasAccess($productItem);
                    $rich_item->classes = $this->getClasses($rich_item);
                    $this->updateStats($rich_item);
                    return $rich_item;
                });
            }

            $rich_chapter = clone $chapter;
            $rich_chapter->log = $this->getUserItem($chapter);
            $rich_chapter->has_access = $this->hasAccess($chapter);
            $rich_chapter->items = $chapterItems ?? [];
            $rich_chapter->classes = $this->getClasses($rich_chapter);
            $itemsWithLogs->push($rich_chapter);
        }
        $this->chapters = $itemsWithLogs;
        $this->updateEnrollmentCounters();
    }


    private function initStats()
    {
        $this->stats = new stdClass;
        $this->stats->lastSeenItem = $this->lastSeenItem();
        $this->stats->itemsCount = 0;
        $this->stats->publishedItemsCount = 0;
        $this->stats->visitedCount = 0;
        $this->stats->startedCount = 0;
        $this->stats->completedCount = 0;
    }

    private function updateStats($item)
    {
        $this->stats->itemsCount++;
        if ($item->is_published)
            $this->stats->publishedItemsCount++;
        if ($item->log->is_visited ?? 0)
            $this->stats->visitedCount++;
        if ($item->log->is_started ?? 0)
            $this->stats->startedCount++;
        if ($item->log->is_completed ?? 0)
            $this->stats->completedCount++;
    }

    private function updateEnrollmentCounters()
    {
        if (!($this->enrollment instanceof Subscription))
            return;

        $updateRequired = $this->enrollment->visited_count != $this->stats->visitedCount || $this->enrollment->started_count != $this->stats->startedCount || $this->enrollment->completed_count != $this->stats->completedCount;
        if ($updateRequired) {
            $this->enrollment->visited_count = $this->stats->visitedCount;
            $this->enrollment->started_count = $this->stats->startedCount;
            $this->enrollment->completed_count = $this->stats->completedCount;
            $this->enrollment->save();
        }
    }

    private function lastSeenItem()
    {
        $userItem = UserItem::query()
            ->with('product_item')
            ->where('user_id', UserService::userId())
            ->where('product_id', $this->product->id)
            ->latest('started_at')
            ->first();

        if ($userItem instanceof UserItem)
            return $userItem->productItem;

        return $this->product->firstItem();
    }

    private function initUserItems()
    {
        $items = $this->product->items()->get()->map(function (ProductItem $item) {
            if (!is_null($item->rootItem)) {
                return $item->rootItem;
            }
            return $item;
        });

        $this->userItems = UserItem::query()
            ->where('user_id', $this->userId)
            ->whereIn('item_id', $items->pluck('id')->toArray())
            ->orderBy('started_at', 'desc')
            ->get()
            ->groupBy('item_id')
            ->toArray();
    }

    private function getUserItem(ProductItem $productItem)
    {
        $productItemId = !is_null($productItem->root_item) ? $productItem->root_item : $productItem->getKey();
        return isset($this->userItems[$productItemId]) ? UserItem::hydrate($this->userItems[$productItemId])->first() : null;
    }

    private function hasAccess(ProductItem $item): bool
    {
        if (AccessService::isAdminUser()) {
            return true;
        }

        return $this->enrollment->access_percent >= $this->itemPercentPosition($item);
    }

    private function initLastItemOrderPosition()
    {
        $this->lastItemOrderPosition = $this->product->lastItemOrderPosition();
    }

    private function itemPercentPosition(ProductItem $item): int
    {
        return intval(round(($item->order / $this->lastItemOrderPosition) * 100));
    }

    private function getClasses(ProductItem $item): string
    {
        if (is_null($item))
            return '';

        $classes = $item->type->key();
        if (!$item->has_access)
            return "$classes locked";

        return match (true) {
            is_null($item->log) => "$classes not-visited",
            $item->log->is_completed => "$classes completed",
            $item->log->is_started => "$classes started",
            $item->log->is_visited => "$classes visited",
            default => '',
        };
    }
}
