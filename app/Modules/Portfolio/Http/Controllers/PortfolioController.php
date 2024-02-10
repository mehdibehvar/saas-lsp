<?php

namespace App\Modules\Portfolio\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Portfolio\Http\Filters\PortfolioFilter;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PortfolioController extends Controller
{
    public function __construct(private PortfolioRepository $portfolioRepository)
    {
    }

    public function list(Request $request)
    {
        $portfolios = (new PortfolioFilter())
            ->search($request->get('s'))
            ->paginate(config('pagination.default_per_page'));

        return WebResponse::view('modules.portfolio.list', compact('portfolios'));
    }

    public function add(Request $request)
    {
        return WebResponse::view('modules.portfolio.add');
    }

    public function edit(Request $request, int $id)
    {
        $portfolio = $this->portfolioRepository->find($id);

        return WebResponse::view('modules.portfolio.edit', compact('portfolio'));
    }
}
