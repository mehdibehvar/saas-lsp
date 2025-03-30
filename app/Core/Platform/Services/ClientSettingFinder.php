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

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\ClientSetting;
use App\Core\Platform\Repositories\ClientSettingRepository;
use App\Utilities\ModelHashId;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ClientSettingFinder
{
    public function __construct(
        private readonly ClientSettingRepository $repository
    ) {
    }

    /**
     * Find a ClientSetting by identifier (key or hash_id).
     */
    public function find(string $identifier): ClientSetting
    {
        $model = $this->findByKey($identifier);

        if (!$model) {
            $model = $this->findByHashId($identifier);
        }

        if (!$model) {
            throw new ModelNotFoundException("ClientSetting with identifier '{$identifier}' not found");
        }

        return $model;
    }

    /**
     * Find a ClientSetting by key.
     */
    private function findByKey(string $key): ?ClientSetting
    {
        return $this->repository->findByField(field: 'key', value: $key)->first();
    }

    /**
     * Find a ClientSetting by hash_id.
     */
    private function findByHashId(string $hashId): ?ClientSetting
    {
        $id = ModelHashId::decode($hashId);

        if (!is_numeric($id)) {
            return null;
        }

        return $this->repository->find($id);
    }
}
