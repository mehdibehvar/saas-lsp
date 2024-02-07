<?php

namespace App\Modules\Portfolio\Services;

use App\Modules\Portfolio\DTOs\PortfolioServiceDTO;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Repositories\PortfolioRepository;

class PortfolioService
{
    public function __construct(private PortfolioServiceDTO $portfolioServiceDTO, private PortfolioRepository $portfolioRepository)
    {

    }

    public function save(): Portfolio
    {

    }

    private function create(): Portfolio
    {

    }

    private function update(): Portfolio
    {

    }
}
