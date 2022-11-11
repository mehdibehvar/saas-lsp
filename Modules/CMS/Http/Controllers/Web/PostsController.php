<?php

namespace Modules\CMS\Http\Controllers\Web;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CMS\Entities\Post;

class PostsController extends Controller
{

    public function index()
    {
        $posts = Post::select(['id', 'title', 'slug', 'author', 'status', 'seo', 'created_at'])->latest()->get();
        return view('cms::posts-index', compact('posts'));
    }

}
