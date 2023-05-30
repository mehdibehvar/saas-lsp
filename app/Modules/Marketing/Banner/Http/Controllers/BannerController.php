<?php

namespace App\Modules\Marketing\Banner\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Marketing\Banner\Entities\Banner;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BannerController extends Controller
{
    public function list()
    {
        $banners = Banner::latest()->paginate();

        return WebResponse::view('modules.marketing.banner.list', compact('banners'));
    }
}
