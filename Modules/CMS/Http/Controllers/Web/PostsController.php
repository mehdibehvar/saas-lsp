<?php

namespace Modules\CMS\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CMS\Entities\Post;
use Modules\CMS\Http\Requests\Web\StorePostRequest;

class PostsController extends Controller
{

    public function index()
    {
        // TODO add comments
        $posts = Post::select(['id', 'title', 'slug', 'author', 'status', 'seo', 'created_at'])->latest()->get();
        return view('cms::posts-index', compact('posts'));
    }

    public function create()
    {
        // TODO add personas list
        // TODO add author role
        // return view('cms::posts-create');
        dd('create post');
    }

    public function store(StorePostRequest $request)
    {
        $data = $request->all();
        $data['persona_ids'] = json_encode(['1', '2']);
        $result = Post::create($data);
        return $result->toArray();
    }
}
