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

namespace App\Modules\Support\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Persona\Entities\Persona;
use App\Modules\Support\Entities\Topic;
use Illuminate\View\Component;

class EntityLink extends Component
{
    public function __construct(
        public Topic $topic
    ) {
    }

    public function render()
    {
        $entityRouteData = $this->getEntityRouteData();
        $isValidEntity   = !empty($entityRouteData);
        $topic           = $this->topic;

        return WebResponse::viewRender(
            'modules.support.topic.widgets.entity-link',
            compact('isValidEntity', 'entityRouteData', 'topic')
        );
    }

    private function getEntityRouteData(): array
    {
        $entity    = $this->topic->entity;
        $modelData = config('support.model_map');

        if ($this->isValidEntity($entity, $modelData)) {
            return $this->generateEntityRouteData($entity, $modelData[$entity->getTable()]);
        }

        return [];
    }

    private function isValidEntity(mixed $entity, array $modelData): bool
    {
        return $entity && isset($modelData[$entity->getTable()]);
    }

    private function generateEntityRouteData(mixed $entity, array $entityData): array
    {
        if (isset($entityData['route']) && $entityData['route']) {
            $routeParams = $this->getRouteParams($entity, $entityData['model']);

            return [
                'route'    => $entityData['route'],
                'params'   => $routeParams,
                'property' => $entityData['property'] ?? null,
            ];
        }

        return [];
    }

    private function getRouteParams(mixed $entity, string $model)
    {
        if (Persona::class === $model) {
            return $entity->id;
        }

        return [
            'product'   => $entity->product->slug,
            'chapterId' => $entity->parent_id,
            'itemId'    => $entity->id,
        ];
    }
}
