<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseBuilder;
use App\Transformers\BaseTransformer;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Prettus\Repository\Eloquent\BaseRepository;

class BaseController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    protected BaseRepository $repository;
    protected BaseTransformer $transformer;
    protected ResponseBuilder $response;

    public function __construct(BaseRepository $repository, BaseTransformer $transformer)
    {
        $this->repository  = $repository;
        $this->transformer = $transformer;
        $this->response    = new ResponseBuilder(resolve(Request::class));
    }

    public function getRepository(): BaseRepository
    {
        return $this->repository;
    }
}
