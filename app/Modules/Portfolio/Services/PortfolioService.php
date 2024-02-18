<?php

namespace App\Modules\Portfolio\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attribute\Repositories\AttributeRepository;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\Portfolio\DTOs\PortfolioServiceDTO;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Exceptions\Business\PortfolioApplicationException;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use Illuminate\Database\Eloquent\Collection;

class PortfolioService
{
    public function __construct(
        private PortfolioServiceDTO $portfolioServiceDTO,
        private PortfolioRepository $portfolioRepository,
        private TermRepository $termRepository,
        private AttributeRepository $attributeRepository
    )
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
        $this->termRepository->syncTerms(
            $portfolio,
            $this->portfolioServiceDTO->getTags(),
            $this->portfolioServiceDTO->getCategories(),
            $this->portfolioServiceDTO->getMainCategory()
        );

        if($this->portfolioServiceDTO->getAttributes()){
            $this->attributeRepository->sync($portfolio->id,'portfolio', $this->portfolioServiceDTO->getAttributes());
        }

        $thumbnail = $this->saveThumbnail($portfolio);
        $mainVideo = $this->saveMainVideo($portfolio);

        return $this->portfolioRepository->update([
            'thumbnail_uri' => $thumbnail->url,
            'video_uri' => $mainVideo->url,
        ], $portfolio->id);
    }

    private function update(): Portfolio
    {
        $portfolio = $this->portfolioRepository->find($this->portfolioServiceDTO->getPortfolioId());
        if(!$portfolio){
           throw PortfolioApplicationException::portfolioNotFound();
        }

        $this->termRepository->syncTerms(
            $portfolio,
            $this->portfolioServiceDTO->getTags(),
            $this->portfolioServiceDTO->getCategories(),
            $this->portfolioServiceDTO->getMainCategory()
        );
        if($this->portfolioServiceDTO->getAttributes()){
            $portfolio->attributes()->sync($this->portfolioServiceDTO->getAttributes());
        }

        $data = $this->prepareData($portfolio);
        $thumbnail = $this->saveThumbnail($portfolio);
        $mainVideo = $this->saveMainVideo($portfolio);

        $data['thumbnail_uri'] = $thumbnail?->url ?? $portfolio->thumbnail_uri;
        $data['video_uri'] = $mainVideo?->url ?? $portfolio->video_uri;

        $portfolio = $this->portfolioRepository->update($data, $portfolio->id);

        return $portfolio;
    }

    private function prepareData(Portfolio $portfolio = null): array
    {
        return [
            'status' => $this->portfolioServiceDTO->getStatus() ?? $portfolio?->status,
            'name' => $this->portfolioServiceDTO->getName() ?? $portfolio?->name,
            'start_date' => $this->portfolioServiceDTO->getStartDate() ?? $portfolio?->start_date,
            'end_date' => $this->portfolioServiceDTO->getEndDate() ?? $portfolio?->end_date,
            'url' => $this->portfolioServiceDTO->getUrl() ?? $portfolio?->url,
            'description' => $this->portfolioServiceDTO->getDescription() ?? $portfolio?->description,
            'progress_percent' => $this->portfolioServiceDTO->getProgressPercent() ?? $portfolio?->progress_percent,
            'brand_id' => $this->portfolioServiceDTO->getBrandId() ?? $portfolio?->brand_id,
        ];
    }

    private function saveThumbnail(Portfolio $portfolio): ?Attachment
    {
        if(!$this->portfolioServiceDTO->getThumbnail()){
            return null;
        }

        $fileData                = json_decode($this->portfolioServiceDTO->getThumbnail(), true);
        $fileData['entity_type'] = $portfolio->getMorphClass();
        $fileData['entity_id']   = $portfolio->getKey();

        return Attachment::createOrUpdate($fileData);
    }

    private function saveMainVideo(Portfolio $portfolio): ?Attachment
    {
        if(!$this->portfolioServiceDTO->getVideo()){
            return null;
        }

        $fileData                = json_decode($this->portfolioServiceDTO->getVideo(), true);
        $fileData['entity_type'] = $portfolio->getMorphClass();
        $fileData['entity_id']   = $portfolio->getKey();

        return Attachment::createOrUpdate($fileData);
    }

    private function saveGallery(Portfolio $portfolio): Collection
    {
        return Collection::empty();
    }
}
