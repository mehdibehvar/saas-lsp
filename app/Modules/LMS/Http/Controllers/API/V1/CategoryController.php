<?php

namespace Modules\LMS\Http\Controllers\API\V1;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CategoryController extends Controller
{
    public function list(Request $request)
    {
        authorize(['manage_products']);
        $categories = Taxonomy::categories()->with('category_item')->get()->map(function ($taxonomy){
            return [
                'id' => $taxonomy->term_id,
                'name' => $taxonomy->category_item->name,
                'text' => $taxonomy->category_item->name,
            ];
        })->toArray();
        return ResponseFactory::json($categories);
    }
}
