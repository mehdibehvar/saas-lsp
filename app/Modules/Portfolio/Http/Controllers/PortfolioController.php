<?php

namespace App\Modules\Portfolio\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use App\Modules\Portfolio\Http\Filters\PortfolioFilter;
use App\Modules\Portfolio\Http\Resources\Web\PortfolioAddOrEditResourceTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PortfolioController extends Controller
{
    public function __construct(private PortfolioRepository $portfolioRepository, private TermRepository $termRepository)
    {
    }

    public function list(Request $request)
    {
        $portfolios = (new PortfolioFilter())
            ->search($request->get('s'))
            ->paginate(config('pagination.default_per_page'));

        return WebResponse::view('modules.portfolio.list', compact('portfolios'));
    }

    public function add(Request $request, Portfolio $portfolio)
    {
        $terms = $this->termRepository->orderBy('id', 'DESC')->all(['id', 'name_fa', 'type']);
        $categories = $terms->where('type', TermType::Category->value);
        $tags       = $terms->where('type', TermType::Tag->value);
        $statuses = PortfolioStatus::cases();

        $transformer = new PortfolioAddOrEditResourceTransformer($request);

        return WebResponse::view('modules.portfolio.add', compact('statuses'));
    }

    public function edit(Request $request, int $id)
    {
        $portfolio = $this->portfolioRepository->find($id);

        return WebResponse::view('modules.portfolio.edit', compact('portfolio'));
    }
}
