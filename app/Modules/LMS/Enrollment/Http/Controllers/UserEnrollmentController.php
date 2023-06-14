<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Http\Resources\Api\V1\UserEnrollmentsResource;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductController as APIProductController;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductEditorController;
use Illuminate\Http\Request;

class UserEnrollmentController
{
    public function list(Request $request)
    {
        $enrollments = Enrollment::with(['product'])
            ->where('user_id', $request->user()->id)
            ->get();

        $enrollments = UserEnrollmentsResource::collection($enrollments);

        return WebResponse::view('modules.me.enrollment.list.index', compact('enrollments'));
    }

    public function screen(Request $request, Product $product)
    {
        $chapters = $product->items()->with(['attachments', 'items', 'items.attachments'])->where('type', ProductItemType::Chapter)->get();

        return WebResponse::view('modules.me.enrollment.screen.index', compact('product', 'chapters'));
    }
}
