<?php

declare(strict_types=1);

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

namespace App\Modules\SalesFlow\Receivable\Services\Proforma;

use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductTransformer;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Repositories\CartItemRepository;
use App\Modules\SalesFlow\Receivable\Services\Proforma\Types\SuggestedItem;
use App\Services\Tax;
use App\Transformers\PriceTransformer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SuggestedItems
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly TaskRepository $taskRepository,
        private readonly CartItemRepository $cartItemRepository,
        private readonly ProductTransformer $productTransformer,
        private readonly PriceTransformer $priceTransformer,
        private readonly Tax $tax,
    ) {
    }

    public function prepareData(string $mobile): ?SuggestedItem
    {
        /** @var null|User $user */
        $user = $this->userRepository
            ->withCount('enrollments')
            ->where('mobile', '=', $mobile)
            ->first();

        return $user ? $this->getDataFromUser($user) : $this->getDataFromTask($mobile);
    }

    private function getDataFromUser(User $user): SuggestedItem
    {
        $lmsProduct = (new Product())->getMorphClass();

        $cartItems = $this->fetchCartItems($user, $lmsProduct);
        $tasks = $this->fetchTasksForUser($user, $lmsProduct);

        $products = $this->transformEntities(collect([...$cartItems, ...$tasks]));

        return $this->createSuggestedItemDTO(
            $user->enrollments_count,
            $user->full_name ?? 'کاربر',
            $user->mobile,
            $user->created_at->diffInDays(),
            $products
        );
    }

    private function getDataFromTask(string $mobile): ?SuggestedItem
    {
        $lmsProduct = (new Product())->getMorphClass();

        $tasks = $this->taskRepository
            ->newQuery()
            ->where('mobile', '=', $mobile)
            ->where('entity_type', '=', $lmsProduct)
            ->get();

        if ($tasks->isEmpty()) {
            return null;
        }

        $products = $this->transformEntities($tasks);
        $task = $tasks->first();

        return $this->createSuggestedItemDTO(
            0,
            $task->full_name,
            $task->mobile,
            $task->created_at->diffInDays(),
            $products
        );
    }

    private function fetchCartItems(User $user, string $entityType): Collection
    {
        return $this->cartItemRepository
            ->where('entity_type', '=', $entityType)
            ->whereHas('cart', function ($query) use ($user) {
                $query
                    ->where('user_id', $user->id)
                    ->whereIn('status', [CartStatus::PENDING, CartStatus::DRAFT]);
            })
            ->with('entity')
            ->get();
    }

    private function fetchTasksForUser(User $user, string $entityType): Collection
    {
        return $this->taskRepository
            ->newQuery()
            ->where('user_id', '=', $user->id)
            ->where('entity_type', '=', $entityType)
            ->whereHas('state', function (Builder $query): void {
                $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
            })
            ->with('entity')
            ->get();
    }

    private function transformEntities(Collection $entities): Collection
    {
        $collect = collect();

        foreach ($entities as $entity) {
            if ($entity->entity && ! $collect->where('id', $entity->entity->id)->first()) {
                $collect->push($this->productTransformer->transformOne($entity->entity)->toArray());
            }
        }
        return $collect;
    }

    private function createSuggestedItemDTO(
        int $enrollmentsCount,
        string $fullName,
        string $mobile,
        int $daysSinceCreated,
        Collection $products
    ): SuggestedItem {

        return new SuggestedItem(
            $enrollmentsCount,
            $fullName,
            $mobile,
            $daysSinceCreated,
            $products,
            $this->priceTransformer,
            $this->tax
        );
    }
}
