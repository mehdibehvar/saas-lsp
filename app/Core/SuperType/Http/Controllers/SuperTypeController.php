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

namespace App\Core\SuperType\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\SuperType\Entities\SuperType;
use App\Core\SuperType\Http\Filters\SuperTypeFilter;
use App\Core\SuperType\Validator\SuperTypeValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class SuperTypeController
{
    public function list(Request $request)
    {
        $types = (new SuperTypeFilter())
            ->search($request->get('s'))
            ->type($request->get('et'))
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view('modules.core.super-type.list', compact('types'));
    }

    public function add()
    {
        $icons = Icon::getForSelect();

        return WebResponse::view('modules.core.super-type.form', compact('icons'));
    }

    public function edit(SuperType $superType)
    {
        $icons = Icon::getForSelect();

        return WebResponse::view(
            'modules.core.super-type.form',
            compact('superType', 'icons')
        );
    }

    public function createOrUpdate(Request $request, SuperType $superType)
    {
        $validator        = SuperTypeValidator::validateOrFail($request->all());
        $data             = $validator->only(['name_en', 'name_fa', 'entity_type', 'description']);
        $values           = $validator->get('values');
        $keys             = $validator->get('keys');
        $payload          = array_filter(array_combine($keys, $values));
        $payload['color'] = $validator->get('color');
        $payload['icon']  = $validator->get('icon');

        $superType->creator_id  = UserService::userId();
        $superType->name_en     = $data['name_en'];
        $superType->name_fa     = $data['name_fa'];
        $superType->entity_type = $data['entity_type'];
        $superType->description = $data['description'];
        $superType->payload     = $payload;
        $superType->save();

        return JsonResponse::success('تایپ مورد نظر با موفقیت ایجاد شد.');
    }

    public function delete(SuperType $superType)
    {
        $superType->delete();

        return JsonResponse::success('تایپ مورد نظر با موفقیت حذف شد.');
    }
}
