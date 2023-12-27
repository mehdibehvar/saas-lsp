<?php

namespace App\Modules\Shop\Repositories;

use App\Modules\CMS\Entities\Post;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Entities\Variant;
use Prettus\Repository\Eloquent\BaseRepository;

class VariantRepository extends BaseRepository
{
    public function model()
    {
        return Variant::class;
    }
}
