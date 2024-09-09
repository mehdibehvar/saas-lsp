<?php

declare(strict_types=1);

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

namespace App\Core\Attribute\Http\Controllers;

use App\Core\Attribute\Http\Filters\AttributeFilter;
use App\Core\Attribute\Http\Requests\Web\ListRequest;
use App\Core\Attribute\Http\Resources\Web\AttributeListResourceTransformer;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Http\Controllers\Controller;

class AttributeController extends Controller
{
    public function list(ListRequest $request)
    {
        $attributes = (new AttributeFilter())
            ->search($request->get('s'))
            ->byEntity($request->get('entity'), (int)$request->get('entity_id'))
            ->byCategoryId((int)$request->get('category_id'))
            ->byTemplate($request->get('template'))
            ->with($request->get('with', []))
            ->latest()
            ->paginate();

        if ($request->ajax()) {
            return JsonResponse::success('', [
                'attributes' => $attributes,
            ]);
        }

        $categories = Term::query()
            ->select(['id', 'name_fa', 'type'])
            ->where('type', TermType::Category->value)
            ->where('module', $request->get('menu', TermModule::Shop->value))
            ->latest()
            ->get();

        $transformer = new AttributeListResourceTransformer($request, $attributes);
        $transformer = $transformer->setCategories($categories)->transform();

        return WebResponse::view('modules.core.attribute.list', compact('transformer'));
    }
}
