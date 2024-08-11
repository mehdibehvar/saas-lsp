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

namespace App\Modules\Portfolio\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Http\Resources\Web\PortfolioListResourceTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use App\Modules\Portfolio\Services\PortfolioCrudDataService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PortfolioController extends Controller
{
    public function __construct(
        private readonly PortfolioRepository $portfolioRepository,
        private readonly TermRepository      $termRepository,
    )
    {
    }

    public function list(Request $request)
    {
        $query = $this->portfolioRepository->with([
            'brand',
            'categories' => static function ($query): void {
                $query
                    ->withPivot(['is_main', 'term_type'])
                    ->wherePivot('is_main', '=', true);
            },
        ]);

        if ($request->get('s')) {
            $query->where('name', 'LIKE', "%{$request->get('s')}%");
        }

        if ((int)$request->get('category')) {
            $categoryId = (int)$request->get('category');
            $query->whereHas('terms', static function ($query) use ($categoryId): void {
                $query->where('term_id', $categoryId);
            });
        }

        $portfolios = $query->orderBy('id', 'desc')->paginate(config('pagination.default_per_page'));

        $categories = $this->termRepository
            ->where('type', TermType::Category->value)
            ->where('module', TermModule::Portfolio->value)
            ->orderBy('id', 'DESC')
            ->all(['id', 'name_fa', 'type']);


        $transformer = new PortfolioListResourceTransformer($request, $portfolios);
        $transformer = $transformer
            ->setCategories($categories)
            ->transform();

        return WebResponse::view('modules.portfolio.list', compact('transformer'));
    }


    public function add(Request $request, Portfolio $portfolio)
    {
        $transformer = resolve(PortfolioCrudDataService::class)->load($request,$portfolio);
        return WebResponse::view('modules.portfolio.add', compact('transformer'));
    }

    public function edit(Request $request, Portfolio $portfolio)
    {
        $transformer = resolve(PortfolioCrudDataService::class)->load($request,$portfolio);
        return WebResponse::view('modules.portfolio.edit', compact('transformer'));
    }

}
