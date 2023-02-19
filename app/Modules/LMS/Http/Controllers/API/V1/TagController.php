<?php

namespace App\Modules\LMS\Http\Controllers\API\V1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TagController extends Controller
{
    public function list(Request $request)
    {
        $tags_query = get_terms([
            'taxonomy' => 'post_tag',
            'hide_empty' => false
        ]);
        $tags = array_map(function($tag){
            return [
                'id' => $tag->term_id,
                'name' => $tag->name,
                'text' => $tag->name,
            ];
        },$tags_query);
        return ResponseFactory::json($tags);
    }
}
