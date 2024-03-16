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

namespace App\Modules\Portfolio\Http\Controllers;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attribute\Entities\Attribute;
use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Http\Resources\Web\PortfolioAddOrEditResourceTransformer;
use App\Modules\Portfolio\Http\Resources\Web\PortfolioListResourceTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PortfolioController extends Controller
{
    public function __construct(
        private PortfolioRepository $portfolioRepository,
        private BrandRepository $brandRepository,
        private TermRepository $termRepository
    ) {}

    public function list(Request $request)
    {
        $query = $this->portfolioRepository->with([
            'brand',
            'categories' => static function ($query): void {
                $query
                    ->withPivot(['is_main', 'term_type'])
                    ->wherePivot('is_main', '=', true)
                ;
            },
        ]);

        if ($request->get('s')) {
            $query->where('name', "%{$request->get('s')}%", 'LIKE');
        }

        if ((int) $request->get('category')) {
            $categoryId = (int) $request->get('category');
            $query->whereHas('terms', static function ($query) use ($categoryId): void {
                $query->where('term_id', $categoryId);
            });
        }

        $portfolios = $query->orderBy('id', 'desc')->paginate(config('pagination.default_per_page'));

        $categories = $this->termRepository
            ->where('type', TermType::Category->value)
            ->orderBy('id', 'DESC')
            ->all(['id', 'name_fa', 'type'])
        ;

        $transformer = new PortfolioListResourceTransformer($request, $portfolios);
        $transformer = $transformer
            ->setCategories($categories)
            ->transform()
        ;

        return WebResponse::view('modules.portfolio.list', compact('transformer'));
    }

    public function addOrEdit(Request $request, Portfolio $portfolio)
    {
        $portfolio->load(['categories', 'tags', 'attributes', 'attachments' => function ($query) {
            $query->orderByDesc('id');
        }]);

        $terms       = $this->termRepository->orderBy('id', 'DESC')->all(['id', 'name_fa', 'type']);
        $categories  = $terms->where('type', TermType::Category->value);
        $tags        = $terms->where('type', TermType::Tag->value);
        $brands      = $this->brandRepository->all(['id', 'name_fa']);
        $attributes  = Attribute::query()->where('entity', AttributeEntity::Portfolio)->get();
        $gallery     = $portfolio->attachments->where('type', AttachmentType::GALLERY);
        $transformer = (new PortfolioAddOrEditResourceTransformer($request, $portfolio))
            ->setCategories($categories)
            ->setTags($tags)
            ->setBrands($brands)
            ->setAttributes($attributes)
            ->setGallery($gallery)
            ->transform()
        ;

        if ($request->is('*/edit')) {
            return WebResponse::view('modules.portfolio.edit', compact('transformer'));
        }

        return WebResponse::view('modules.portfolio.add', compact('transformer'));
    }
}
