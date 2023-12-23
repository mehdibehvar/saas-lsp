<?php

namespace App\Core\User\Repositories;

use App\Core\User\Entities\User;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class UserRepository extends BaseRepository
{
    public function model(): string
    {
        return User::class;
    }

    public function findByMobile(string $mobile): Model|null
    {
        return $this->queryWithAppliesAndWithoutFilters()->byMobile($mobile)->first();
    }
}
