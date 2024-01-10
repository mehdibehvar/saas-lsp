<?php

namespace App\Core\User\Repositories;

use App\Models\BaseModel;
use App\Core\User\Entities\User;
use App\Repositories\BaseRepository;

class UserRepository extends BaseRepository
{
    public function model(): string
    {
        return User::class;
    }

    public function findByMobile(string $mobile): BaseModel|null
    {
        return $this->queryWithAppliesAndWithoutFilters()->byMobile($mobile)->first();
    }
}
