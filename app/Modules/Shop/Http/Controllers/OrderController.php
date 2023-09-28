<?php

namespace App\Modules\Shop\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Modules\Shop\DTOs\CreateOrUpdateProductDTO;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Entities\Variant;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\OrderFilter;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Validators\CreateOrUpdateProductValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{

    public function list(Request $request)
    {
        $orders = (new OrderFilter)
            ->select(['*'])
           // ->search($request->get('s'))
            ->whereNotIn('id', $request->get('nti'))
            ->with(['category'])
            ->latest()
            ->paginate();

        return WebResponse::view('modules.shop.order.list', get_defined_vars());
    }
}
