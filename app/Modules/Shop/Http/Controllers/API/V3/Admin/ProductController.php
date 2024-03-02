<?php

namespace App\Modules\Shop\Http\Controllers\API\V3\Admin;


use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\Shop\Http\Transformers\V3\Admin\ProductTransformer;
use App\Modules\Shop\Repositories\ProductRepository;
use Illuminate\Http\Request;

class ProductController extends BaseAdminAPIController
{
    public function __construct(
        protected ProductTransformer       $productTransformer,
    )
    {
        parent::__construct(resolve(ProductRepository::class), resolve(ProductTransformer::class));
    }


}
