<?php

namespace App\Modules\Marketing\PageEditor\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Marketing\PageEditor\Validators\PageMetaValidator;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PageMetaController
{
    public function updateForm(Request $request)
    {
        $metadata = PageMeta::query()
            ->where('route_name', '=', $request->get('route_name'))
            ->where('entity_type', '=', $request->get('entity_type'))
            ->where('entity_id', '=', $request->get('entity_id'))
            ->first();
        $html = WebResponse::appView('module.marketing.page-editor.index', [
            'metadata' => $metadata,
            'route_name' => $request->get('route_name'),
            'entity_type' => $request->get('entity_type'),
            'entity_id' => $request->get('entity_id'),
            'meta_type' => $request->get('meta_type'),
            'key' => $request->get('key'),
        ])->render();

        return JsonResponse::json('', Response::HTTP_OK, compact('html'));
    }

    public function createOrUpdate(Request $request, PageMeta $pageMeta)
    {
        $validator = PageMetaValidator::validateOrFail($request->all());
        $data = $validator->only(['route_name', 'meta_type', 'entity_type', 'entity_id', 'meta_key']);


        $pageMeta->created_by = UserService::userId();
        $pageMeta->route_name = $data['route_name'];
        $pageMeta->meta_type = $data['meta_type'];
        $pageMeta->entity_type = $data['entity_type'];
        $pageMeta->meta_key = $data['meta_key'];
        $pageMeta->entity_id = $data['entity_id'];
        $pageMeta->meta_value = $this->normalizeMetaValue($request->only($pageMeta->meta_type->keys()));
        $pageMeta->save();

        return JsonResponse::success('اطلاعات صفحه با موفقیت ذخیره شدند.');
    }

    private function normalizeMetaValue(array $data): array
    {
        if (isset($data['video'])) {
            $attachment = Attachment::createOrUpdate(json_decode($data['video'], true));
            $data['video'] = $attachment->url;
        }
        if (isset($data['image'])) {
            $attachment = Attachment::createOrUpdate(json_decode($data['image'], true));
            $data['image'] = $attachment->url;
        }

        return $data;
    }
}
