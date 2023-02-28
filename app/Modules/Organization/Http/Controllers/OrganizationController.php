<?php

namespace App\Modules\Organization\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Http\Filters\UsersFilter;
use App\Modules\Organization\Entities\Organization;
use App\Modules\Organization\Entities\OrganizationResource;
use App\Modules\Organization\Http\Filters\OrganizationFilter;
use App\Modules\Organization\Http\Filters\ResourcesFilter;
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
            ->parent($request->get('parent'))
            ->paginate($pageSize);

        return WebResponse::appView(
            'module.organization.list',
            compact('organizations')
        );
    }

    public function add()
    {
        $organizations = $this->getOrganizations();
        $users = $this->getUsers();

        return WebResponse::appView('module.organization.form', compact('organizations', 'users'));
    }

    public function edit(Organization $organization)
    {
        $organizations = $this->getOrganizations();
        $users = $this->getUsers();

        return WebResponse::appView(
            'module.organization.form',
            compact('organization', 'organizations', 'users')
        );
    }

    public function createOrUpdate(Organization $organization, Request $request)
    {
        $validator = OrganizationValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'parent_id', 'max_discount_percent', 'slug',
                                     'name_en', 'name_fa', 'size', 'type',
                                     'description', 'supervisors_id',
                                 ]);

        $organization->owner_id = auth()->id();
        $organization->parent_id = $data['parent_id'];
        $organization->type = $data['type'] ?? null;
        $organization->max_discount_percent = $data['max_discount_percent'];
        $organization->slug = $data['slug'];
        $organization->name_en = $data['name_en'];
        $organization->name_fa = $data['name_fa'];
        $organization->size = $data['size'];
        $organization->description = $data['description'];
        $organization->supervisors_id = $data['supervisors_id'];
        $organization->payload = null;
        $organization->save();

        $fileData = json_decode($validator->get('logo_url'), true);
        $image = Attachment::createOrUpdate($fileData, $organization->name_fa);
        if ($image) {
            $organization->logo_url = $image->url ?? null;
            $organization->save();

            $organization->attachments()->delete();
            $organization->attachments()->sync($image);
        }

        return JsonResponse::success('سازمان با موفقیت ذخیره شد.');
    }

    public function delete(Organization $organization)
    {
        $organization->delete();

        return JsonResponse::success('سازمان مورد نظر با موفقیت حذف شد.');
    }

    private function getOrganizations(): array
    {
        return Organization::query()
            ->whereNull('parent_id')
            ->pluck('name_fa', 'id')
            ->toArray();
    }

    private function getUsers(): array
    {
        return User::query()->select('id', 'email', 'display_name')->get()->toArray();
    }

    public function resources(Organization $organization, Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');

        $resources = (new ResourcesFilter($organization))
            ->type($request->get('type'))
            ->search($request->get('s'))
            ->paginate($pageSize);

        $types = OrganizationResource::query()
            ->select('entity_type')
            ->groupBy('entity_type')
            ->pluck('entity_type')->toArray();

        return WebResponse::appView(
            'module.organization.resources',
            compact('organization', 'resources', 'types')
        );
    }

    public function deleteResource(Organization $organization, OrganizationResource $organizationResource)
    {

    }
}
