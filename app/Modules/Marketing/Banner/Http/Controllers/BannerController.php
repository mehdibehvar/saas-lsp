<?php

namespace App\Modules\Marketing\Banner\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Marketing\Banner\Entities\Banner;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;

class BannerController extends Controller
{
    public function list()
    {
        $banners = Banner::latest()->paginate();

        return WebResponse::view('modules.marketing.banner.list', compact('banners'));
    }

    public function add()
    {
        return WebResponse::view('modules.marketing.banner.add');
    }

    public function delete(Banner $banner)
    {
        $banner->delete();
        return JsonResponse::json('بنر با موفقیت حذف شد!', Response::HTTP_ACCEPTED);
    }
}
