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

namespace App\Core\Term\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Http\Filters\TermFilter;
use App\Core\Term\Mappers\TermMapper;
use App\Core\Term\Services\Contracts\TermService;
use App\Core\Term\Utilities\TermUtility;
use App\Core\Term\Validators\CreateTermValidator;
use App\Core\Term\Validators\UpdateTermValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;

class TermController extends Controller
{
    private array $children = [];

    public function __construct(
        private readonly MediaService $mediaService,
        private readonly TermService $termService,
    ) {
    }

    public function list(Request $request)
    {
        if (!$request->has('type') || ('tag' !== $request->get('type') && !$request->has('module'))) {
            abort(401);
        }
        $type   = $request->get('type');
        $module = $request->get('type') === TermType::Tag->value ? '' : $request->get('module');

        $terms = (new TermFilter())
            ->select(['id', 'name_en', 'name_fa', 'type', 'content', 'module', 'is_featured', 'parent_id', 'slug', 'cache'])
            ->search($request->get('s'))
            ->byType($type)
            ->where('parent_id', '=', null)
            ->with(['children'])
            ->byModule($module)
            ->latest()
            ->paginate()
        ;

        foreach ($terms as $term) {
            switch ($request->get('module')) {
                case 'shop':
                    $term->relation_children_link = route('shop.product.list', [
                        'category' => $term->id,
                    ]);
                    if (null === $term->parent_id) {
                        $term->load('childrenNodes', 'shopProducts');
                        $term->relation_children_count = collect(
                            TermUtility::flatDescendants($term, 'shopProducts', 'childrenNodes')
                        )
                            ->flatten()
                            ->count()
                        ;
                    } else {
                        $term->relation_children_count = $term->shopProducts()->count();
                    }

                    break;
            }
        }

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'terms' => $terms,
            ]);
        }

        return WebResponse::view('modules.core.term.list', compact('terms'));
    }

    public function create(Request $request)
    {
        CreateTermValidator::validateOrFail($request->all());
        $dto  = TermMapper::requestToCreateDTO($request);
        $term = $this->termService->create($dto);

        return JsonResponse::json('عملیات ایجاد با موفیت انجام شد', Response::HTTP_ACCEPTED, [
            'backUrl' => route('core.term.list', [
                'type'   => $dto->getType(),
                'module' => $dto->getModule(),
            ]),
        ]);
    }

    public function edit(Term $term)
    {
        $terms   = Term::where('type', $term->type)->where('module', $term->module)->where('id', '!=', $term->id)->select(['id', 'name_en', 'name_fa', 'type'])->latest()->get();
        $modules = TermModule::cases();

        return WebResponse::view('modules.core.term.edit', compact('term', 'terms', 'modules'));
    }

    public function update(Term $term, Request $request)
    {
        UpdateTermValidator::validateOrFail($request->all());
        $dto = TermMapper::requestToUpdateDTO($request, $term);
        $this->termService->update($term, $dto);

        return JsonResponse::json('بروزرسانی با موفیت انجام شد', Response::HTTP_ACCEPTED);
    }

    public function delete(Term $term, Request $request)
    {
        $this->termService->delete($term, 'true' === $request->get('deleteChildren'));

        return JsonResponse::json('عملیات حذف با موفقیت انجام شد', Response::HTTP_ACCEPTED);
    }

    public function findAllChildren(int $id): void
    {
        $children = Term::select('id')->where('parent_id', $id)->get();
        foreach ($children as $child) {
            $this->children[] = $child->id;
            $this->findAllChildren($child->id);
        }
    }

    /**
     * Get terms for select input.
     */
    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $type      = $request->get('type');
        $module    = $request->get('type') === TermType::Tag->value ? '' : $request->get('module');
        $termId    = $request->get('term_id') ? (int) $request->get('term_id') : null;

        $data = (new TermFilter())
            ->search($searchKey)
            ->byType($type)
            ->byModule($module)
            ->byMaxDepth(1) // Changed from 2 to 1 since level 2 terms cannot be parents
            ->excludeTermAndDescendants($termId)
            ->select(['id as key', 'name_fa as value'])
            ->latest()
            ->paginate()
            ->toArray()
        ;

        return JsonResponse::success('', compact('data'));
    }
}
