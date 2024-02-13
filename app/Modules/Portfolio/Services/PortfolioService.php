<?php

namespace App\Modules\Portfolio\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Modules\Portfolio\DTOs\PortfolioServiceDTO;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Exceptions\Business\PortfolioApplicationException;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use Illuminate\Database\Eloquent\Collection;

class PortfolioService
{
    public function __construct(private PortfolioServiceDTO $portfolioServiceDTO, private PortfolioRepository $portfolioRepository)
    {

    }

    public function save(): Portfolio
    {
        if($this->portfolioServiceDTO->getPortfolioId()){
            return $this->update();
        }

        return $this->create();
    }

    private function create(): Portfolio
    {
        $data = $this->prepareData();

        $portfolio = $this->portfolioRepository->create($data);

        $this->saveThumbnail($portfolio);
        $this->saveMainVideo($portfolio);

        return $portfolio;
    }

    private function update(): Portfolio
    {
        $portfolio = $this->portfolioRepository->find($this->portfolioServiceDTO->getPortfolioId());
        if(!$portfolio){
           throw PortfolioApplicationException::portfolioNotFound();
        }

        $data = $this->prepareData($portfolio);

        $portfolio = $this->portfolioRepository->update($data, $portfolio->id);

        return $portfolio;
    }

    private function prepareData(Portfolio $portfolio = null): array
    {
        return [
            'status' => $this->portfolioServiceDTO->getStatus(),
            'name' => $this->portfolioServiceDTO->getName(),
            'start_date' => $this->portfolioServiceDTO->getStartDate(),
            'end_date' => $this->portfolioServiceDTO->getEndDate(),
            'url' => $this->portfolioServiceDTO->getUrl(),
            'description' => $this->portfolioServiceDTO->getDescription(),
            'progress_percent' => $this->portfolioServiceDTO->getProgressPercent(),
            'brand_id' => $this->portfolioServiceDTO->getBrandId(),
        ];
    }

    private function saveThumbnail(Portfolio $portfolio): ?Attachment
    {

    }

    private function saveMainVideo(Portfolio $portfolio): ?Attachment
    {

    }

    private function saveGallery(Portfolio $portfolio): Collection
    {

    }
}
