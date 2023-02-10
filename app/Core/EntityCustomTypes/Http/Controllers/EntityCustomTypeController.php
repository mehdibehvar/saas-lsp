<?php

namespace App\Core\EntityCustomTypes\Http\Controllers;

use App\Core\EntityCustomTypes\Entities\EntityCustomType;
use App\Core\EntityCustomTypes\Http\Filters\EntityCustomTypeFilter;
use App\Core\EntityCustomTypes\Validator\EntityCustomTypeValidator;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;

class EntityCustomTypeController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $types = (new EntityCustomTypeFilter)
            ->search($request->get('s'))
            ->type($request->get('et'))
            ->paginate($pageSize);

        return WebResponse::appView('module.core.entity-custom-type.list', compact('types'));
    }

    public function add()
    {
        return WebResponse::appView('module.core.entity-custom-type.form');
    }

    public function edit(EntityCustomType $entityCustomType)
    {
        return WebResponse::appView('module.core.entity-custom-type.form', compact('entityCustomType'));
    }

    public function createOrUpdate(Request $request, EntityCustomType $entityCustomType)
    {
        $validator = EntityCustomTypeValidator::validateOrFail($request->all());
        $data = $validator->only(['name_en', 'name_fa', 'entity', 'description']);
        $map = config('entityCustomType.model_map', []);
        $values = $validator->get('values');
        $keys = $validator->get('keys');
        $payload = array_filter(array_combine($keys, $values));
        $payload['color'] = $validator->get('color');
        $payload['icon'] = $validator->get('icon');

        $entityCustomType->creator_id = UserService::userId();
        $entityCustomType->name_en = $data['name_en'];
        $entityCustomType->name_fa = $data['name_fa'];
        $entityCustomType->entity = $map[$data['entity']];
        $entityCustomType->description = $data['description'];
        $entityCustomType->payload = $payload;
        $entityCustomType->save();

        return JsonResponse::success('تایپ مورد نظر با موفقیت ایجاد شد.');
    }

    public function delete(EntityCustomType $entityCustomType)
    {
        $entityCustomType->delete();

        return JsonResponse::success('تایپ مورد نظر با موفقیت حذف شد.');
    }
}
