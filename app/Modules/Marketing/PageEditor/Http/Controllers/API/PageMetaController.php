<?php

namespace App\Modules\Marketing\PageEditor\Http\Controllers\API;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Modules\Marketing\PageEditor\Entities\PageMetaHistory;
use App\Modules\Marketing\PageEditor\Validators\FormMetaValidator;
use App\Modules\Marketing\PageEditor\Validators\PageMetaValidator;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PageMetaController
{
    public function getMetadata(Request $request)
    {
        $data = PageMeta::query()
            ->where('route_name', '=', $request->get('route_name'))
            ->where('entity_type', '=', $request->get('entity_type'))
            ->where('entity_id', '=', $request->get('entity_id'))
            ->pluck('meta_value', 'meta_key')
            ->toArray();

        return JsonResponse::json('', Response::HTTP_OK, $data);
    }

    public function updateForm(Request $request)
    {
        $validator = FormMetaValidator::fromRequest($request->all());
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $data = $validator->only([
                                     'route_name', 'entity_type', 'entity_id',
                                     'meta_type', 'key', 'default_value',
                                     // image default data
                                     'image_src', 'image_classes', 'image_alt',
                                     // video default data
                                     'video_height', 'video_classes',
                                     'video_width', 'video_src',
                                 ]);
        $data['metadata'] = PageMeta::query()
            ->where('route_name', '=', $data['route_name'])
            ->where('entity_type', '=', $data['entity_type'])
            ->where('entity_id', '=', $data['entity_id'])
            ->where('meta_key', '=', $data['key'])
            ->first();
        $html = WebResponse::view('modules.marketing.page-editor.index', $data)->render();

        return JsonResponse::json('', Response::HTTP_OK, compact('html'));
    }

    public function createOrUpdate(Request $request, PageMeta $pageMeta)
    {
        $validator = PageMetaValidator::fromRequest($request->all());
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $data = $validator->only(['route_name', 'meta_type', 'entity_type', 'entity_id', 'meta_key']);

        $column = $pageMeta->exists ? 'updated_by' : 'created_by';
        $pageMeta->$column = UserService::userId();
        $pageMeta->route_name = $data['route_name'];
        $pageMeta->meta_type = $data['meta_type'];
        $pageMeta->entity_type = $data['entity_type'];
        $pageMeta->meta_key = $data['meta_key'];
        $pageMeta->entity_id = $data['entity_id'];
        $pageMeta->meta_value = $this->normalizeMetaValue($request->only($pageMeta->meta_type->keys()), $pageMeta);
        $pageMeta->save();

        PageMetaHistory::recordHistory($pageMeta);

        return JsonResponse::success('اطلاعات صفحه با موفقیت ذخیره شدند.');
    }

    private function normalizeMetaValue(array $data, PageMeta $pageMeta): array
    {
        if (isset($data['video'])) {
            $videoData = json_decode($data['video'], true);
            $attachment = Attachment::createOrUpdate($videoData);
            $data['video'] = $attachment->url;
            $data['type'] = $videoData['mime_type'] ?? '';
        } else {
            $data['video'] = $pageMeta->meta_value->video ?? null;
            $data['type'] = $pageMeta->meta_value->type ?? null;
        }
        if (isset($data['image'])) {
            $attachment = Attachment::createOrUpdate(json_decode($data['image'], true));
            $data['image'] = $attachment->url;
        } else {
            $data['image'] = $pageMeta->meta_value->image ?? null;
        }

        return $data;
    }
}
