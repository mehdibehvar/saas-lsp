<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Organization\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Organization\Entities\Organization;
use App\Modules\Organization\Entities\OrganizationResource;
use App\Modules\Organization\Enums\OrganizationSize;
use App\Modules\Organization\Enums\OrganizationType;
use App\Modules\Organization\Http\Filters\OrganizationFilter;
use App\Modules\Organization\Http\Filters\ResourcesFilter;
use App\Modules\Organization\Validators\OrganizationValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrganizationController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService
    )
    {
    }

    public function list(Request $request)
    {
        $organizations = (new OrganizationFilter())
            ->search($request->get('s'))
            ->parent($request->get('parent'))
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'organizations'=> $organizations,
            ]);
        }

        return WebResponse::view(
            'modules.organization.list',
            compact('organizations')
        );
    }

    public function add()
    {
        $organizations = $this->getOrganizations();
        $types         = OrganizationType::cases();
        $sizes         = OrganizationSize::cases();

        return WebResponse::view(
            'modules.organization.form',
            compact('organizations', 'types', 'sizes')
        );
    }

    public function edit(Organization $organization)
    {
        $organizations = $this->getOrganizations();
        $types         = OrganizationType::cases();
        $sizes         = OrganizationSize::cases();

        return WebResponse::view(
            'modules.organization.form',
            compact('organization', 'organizations', 'types', 'sizes')
        );
    }

    public function createOrUpdate(Organization $organization, Request $request)
    {
        $validator = OrganizationValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'parent_id', 'max_discount_percent', 'slug',
            'name_en', 'name_fa', 'size', 'type',
            'description', 'supervisors_id', 'unique_id',
        ]);

        $organization->owner_id             = auth()->id();
        $organization->parent_id            = $data['parent_id'];
        $organization->type                 = $data['type'] ?? null;
        $organization->max_discount_percent = $data['max_discount_percent'];
        $organization->slug                 = $data['slug'];
        $organization->name_en              = $data['name_en'];
        $organization->name_fa              = $data['name_fa'];
        $organization->size                 = $data['size'];
        $organization->description          = $data['description'];
        $organization->supervisors_id       = $data['supervisors_id'];
        $organization->payload              = null;
        $organization->save();

        if (isset($data['unique_id']) && $data['unique_id']) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                $data['unique_id'],
                $organization->id,
                $organization->getMorphClass()
            ));
        }

        return JsonResponse::success('سازمان با موفقیت ذخیره شد.');
    }

    public function delete(Organization $organization)
    {
        $organization->delete();

        return JsonResponse::success('سازمان مورد نظر با موفقیت حذف شد.');
    }

    public function resources(Organization $organization, Request $request)
    {
        $resources = (new ResourcesFilter($organization))
            ->type($request->get('type'))
            ->search($request->get('s'))
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        $types = OrganizationResource::query()
            ->select('entity_type')
            ->groupBy('entity_type')
            ->pluck('entity_type')->toArray()
        ;

        return WebResponse::view(
            'modules.organization.resources',
            compact('organization', 'resources', 'types')
        );
    }

    public function deleteResource(Organization $organization, OrganizationResource $organizationResource): void
    {
    }

    private function getOrganizations(): array
    {
        return Organization::query()
            ->whereNull('parent_id')
            ->pluck('name_fa', 'id')
            ->toArray();
    }
}
