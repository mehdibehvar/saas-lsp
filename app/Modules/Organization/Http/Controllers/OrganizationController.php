<?php

namespace App\Modules\Organization\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Organization\Entities\Organization;
use App\Modules\Organization\Http\Filters\OrganizationFilter;
use App\Modules\Organization\Validators\OrganizationValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrganizationController extends Controller
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $organizations = (new OrganizationFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        return WebResponse::appView(
            'module.organization.list',
            compact('organizations')
        );
    }

    public function add()
    {
        return WebResponse::appView('module.organization.form');
    }

    public function edit(Organization $organization)
    {
        return WebResponse::appView(
            'module.core.notification.form',
            compact('organization')
        );
    }

    public function createOrUpdate(Organization $organization, Request $request)
    {
        $validator = OrganizationValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'parent_id', 'max_discount_percent', 'slug',
                                     'name_en', 'name_fa', 'size',
                                     'description', 'supervisors_id',
                                 ]);

        $organization->parent_id = $data['parent_id'];
        $organization->max_discount_percent = $data['max_discount_percent'];
        $organization->slug = $data['slug'];
        $organization->name_en = $data['name_en'];
        $organization->name_fa = $data['name_fa'];
        $organization->size = $data['size'];
        $organization->description = $data['description'];
        $organization->supervisors_id = $data['supervisors_id'];
        $organization->payload = null;
        $organization->save();

        return JsonResponse::success('سازمان با موفقیت ذخیره شد.');
    }

    public function delete(Organization $organization)
    {
        $organization->delete();

        return JsonResponse::success('سازمان مورد نظر با موفقیت حذف شد.');
    }
}
