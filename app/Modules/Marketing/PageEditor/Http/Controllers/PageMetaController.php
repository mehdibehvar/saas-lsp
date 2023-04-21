<?php

namespace App\Modules\Marketing\PageEditor\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Marketing\PageEditor\Validators\PageMetaValidator;
use Illuminate\Http\Request;

class PageMetaController
{
    public function createOrUpdate(Request $request, PageMeta $pageMeta)
    {
        $validator = PageMetaValidator::validateOrFail($request->all());
        $data = $validator->only(['route_name']);

        $pageMeta->route_name = $data['route_name'];
        $pageMeta->save();

        return JsonResponse::success('اطلاعات صفحه با موفقیت ذخیره شدند.');
    }
}
