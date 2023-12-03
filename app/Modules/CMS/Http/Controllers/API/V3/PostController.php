<?php

namespace App\Modules\CMS\Http\Controllers\API\V3;


use App\Criteria\RequestCriteria;
use App\Http\Controllers\Controller;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Http\Repositories\PostRepository;
use App\Modules\CMS\Http\Transformers\V3\PostTransformer;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected PostRepository $repository;

    public function __construct(PostRepository $repository)
    {
        $this->repository = $repository;
    }

    public function list(Request $request)
    {

        $transformer = new PostTransformer($request);
        $this->repository->pushCriteria(new RequestCriteria($transformer,$request));
        $posts = $this->repository->paginate($request->get('per_page'));

        return $transformer->transformMany($posts, 'posts')->toArray();
    }

    public function show(Request $request, Post $post)
    {
        return (new PostTransformer($request))->transformOne($post)->toArray();
    }

}
