<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Certification;

use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Http\Request;

class PanelCertificationController extends Controller
{
    public function index(Request $request, $productSlug)
    {
        $relatedQuestions = Product::whereSlug($productSlug)->first()->items()
            ->where('type', ProductItemType::Contest)
            ->orWhere('type', ProductItemType::Assessment)->get();

        dd($relatedQuestions);
    }
}
