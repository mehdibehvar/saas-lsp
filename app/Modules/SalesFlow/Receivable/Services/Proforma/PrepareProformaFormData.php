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

namespace App\Modules\SalesFlow\Receivable\Services\Proforma;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use App\Models\Contracts\BaseModelContract;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductTransformer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PrepareProformaFormData
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly TaskRepository $taskRepository,
    ) {
    }

    public function prepareData(string $mobile): ProformaTransformer
    {
        /** @var null|User $user */
        $user = $this->userRepository
            ->withCount('enrollments')
            ->where('mobile', '=', $mobile)
            ->first()
        ;

        if (!empty($user)) {
            return $this->getDataFromUser($user);
        }

        return $this->getDataFromTask($mobile);
    }

    private function getDataFromUser(User $user): ProformaTransformer
    {
        $products = collect();

        $user->currentCart()
            ?->items
            ->each(function ($cartItem) use ($products): void {
                $this->addItem($products, $cartItem->entity);
            })
        ;

        $user->tasks()
            ->whereHas('state', function (Builder $query): void {
                $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
            })
            ->get()
            ->each(function ($task) use ($products): void {
                $this->addItem($products, $task->entity);
            })
        ;

        return $this->buildResponse($user, $products);
    }

    private function getDataFromTask(string $mobile): ProformaTransformer
    {
        $tasks = $this->taskRepository
            ->where('mobile', '=', $mobile)
            ->get()
        ;

        if ($tasks->isEmpty()) {
            return $this->emptyResponse();
        }

        $products = collect();
        $tasks->each(function ($task) use ($products): void {
            $this->addItem($products, $task->entity);
        });

        return $this->buildResponse($tasks->first(), $products);
    }

    private function emptyResponse(): ProformaTransformer
    {
        return new ProformaTransformer([]);
    }

    private function buildResponse(
        Task|User $entity,
        Collection $products
    ): ProformaTransformer {
        $daysWithUs = $entity instanceof Task
            ? 0
            : $entity->created_at?->diffInDays(now()) ?? 0;

        return new ProformaTransformer(
            [
                'enrollments_count' => $entity->enrollments_count ?? 0,
                'full_name'         => $entity->full_name,
                'mobile'            => $entity->mobile,
                'days_with_us'      => $daysWithUs,
                'products'          => (new ProductTransformer(request()))
                    ->transformMany($products),
                'total' => ProformaTotalTransformer::make(request(), $products),
            ]
        );
    }

    private function addItem(Collection $products, BaseModelContract $entity): void
    {
        if (!$entity instanceof Product) {
            return;
        }

        if (null !== $products->where('id', '=', $entity->id)->first()) {
            return;
        }

        $products->push($entity);
    }
}
