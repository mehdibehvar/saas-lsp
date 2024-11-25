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
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Events\TermCreated;
use App\Core\Term\Events\TermDeleted;
use App\Core\Term\Events\TermUpdated;
use App\Core\Term\Http\Filters\TermFilter;
use App\Core\Term\Utilities\TermUtility;
use App\Core\Term\Validators\CreateTermValidator;
use App\Core\Term\Validators\UpdateTermValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TermController extends Controller
{
    private array $children = [];

    public function __construct(
        private readonly MediaService $mediaService,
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
        $createTermValidator              = CreateTermValidator::validateOrFail($request->all())->all();
        $createTermValidator['parent_id'] = empty($createTermValidator['parent_id']) ? null : $createTermValidator['parent_id'];
        $mediaUniqueId                    = $createTermValidator['unique_id'] ?? null;
        unset($createTermValidator['unique_id']);

        if ('tag' === $createTermValidator['type']) {
            $createTermValidator['module'] = TermModule::General->value;
        }

        $term = Term::create($createTermValidator);

        if ($mediaUniqueId) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $mediaUniqueId,
                entityId: $term->getKey(),
                entityType: $term->getMorphClass(),
            ));
        }
        event(new TermCreated($term, Auth::user()));

        return JsonResponse::json('عملیات ایجاد با موفیت انجام شد', Response::HTTP_ACCEPTED, [
            'backUrl' => route('core.term.list', [
                'type'   => $createTermValidator['type'],
                'module' => $createTermValidator['module'],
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
        $updateTermValidator              = UpdateTermValidator::validateOrFail($request->all())->all();
        $updateTermValidator['parent_id'] = empty($updateTermValidator['parent_id']) ? null : $updateTermValidator['parent_id'];
        $term->update($updateTermValidator);

        event(new TermUpdated($term, Auth::user()));

        return JsonResponse::json('بروزرسانی با موفیت انجام شد', Response::HTTP_ACCEPTED);
    }

    public function delete(Term $term, Request $request)
    {
        if ('true' === $request->get('deleteChildren')) {
            $this->findAllChildren($term->id);
            Term::whereIn('id', $this->children)->delete();
        } else {
            Term::where('parent_id', $term->id)->update([
                'parent_id' => null,
            ]);
        }

        $term->delete();

        event(new TermDeleted($term, Auth::user()));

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

        $data = (new TermFilter())
            ->search($searchKey)
            ->byType($type)
            ->isParent()
            ->byModule($module)
            ->select(['id as key', 'name_fa as value'])
            ->latest()
            ->paginate()
            ->toArray()
        ;

        return JsonResponse::success('', compact('data'));
    }
}
