<?php

namespace App\Http\Controllers;

use App\Modules\LMS\Product\Entities\Product;
use App\Transformers\TestTransformer;
use Illuminate\Http\Request;

class TestController extends Controller {
    public function getFirst(Request $request) {
        $p = Product::first();

        return (new TestTransformer($request))->transformOne($p)->toArray();
    }

    public function list(Request $request) {
        $p = Product::paginate(2);

        return (new TestTransformer($request))->transformMany($p)->toArray();
    }
}