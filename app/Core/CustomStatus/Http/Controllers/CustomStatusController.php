<?php

namespace App\Core\CustomStatus\Http\Controllers;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\CustomStatus\Http\Filters\CustomStatusFilter;
use App\Core\CustomStatus\Validators\CreateOrUpdateCustomStatusValidator;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\SuperType\Entities\SuperType;
use App\Core\SuperType\Http\Filters\SuperTypeFilter;
use App\Core\SuperType\Validator\SuperTypeValidator;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;

class CustomStatusController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $customStatuses = (new CustomStatusFilter)
            ->search($request->get('s'))
            ->type($request->get('et'))
            ->paginate($pageSize);

        $positions = CustomStatusPosition::list();
        $entities = CustomStatusEntity::list();

        return WebResponse::view('modules.core.custom-status.list', get_defined_vars());
    }


    public function save(Request $request)
    {
        $storeCustomStatusValidator = CreateOrUpdateCustomStatusValidator::validateOrFail($request->all());
        if ($request->filled('custom_status_id')) {
            $customStatus = CustomStatus::find($request->get('custom_status_id'));
            $customStatus->update($storeCustomStatusValidator->validated());
        } else {
            CustomStatus::create($storeCustomStatusValidator->validated());
        }
        return JsonResponse::success('وضعیت سفارشی با موفقیت ذخیره شد.');
    }

    public function delete(CustomStatus $customStatus)
    {
        $customStatus->delete();

        return JsonResponse::success('وضعیت سفارشی مورد نظر با موفقیت حذف شد.');
    }
}
