<?php

namespace App\Core\User\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\User\Entities\Resume;
use App\Modules\LMS\Product\Http\Resources\ProductItemResourceCollection;
use App\Modules\LMS\Product\Http\Resources\ProductsWithDemoItemResourceCollection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

class FacultyMemberResourceCollection extends JsonResource
{
    public function __construct($resource, private ?Resume $resume = null, private $products = null)
    {
        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return [
            'user' => [
//                'avatar_url' => [
//                    'small' => $this->avatar_url,
//                    'large' => str_replace('s=80', 's=200', $this->avatar_url),
//                ],
                'avatar' => transform_image($this->resource, MediaCollectionEnum::AVATAR),
                'slug' => $this->slug,
            ],
            'resume' => $this->resume ? (new UserResumeCollection($this->resume)) : null,
            'products' => $this->products ? ProductsWithDemoItemResourceCollection::collection($this->products) : null,
            'products_total_duration' => $this->products ? $this->getTotalOfAllProductAttachmentDuration() : null,
            'random_demo_items' => $this->getRandomDemoItems($request, $this->products),
            'communities' => $this->products ? $this->getCommunities($this->products) : null,
        ];
    }


    private function getTotalOfAllProductAttachmentDuration(): int
    {
        $totalAttachmentDurations = 0;
        foreach ($this->products as $product) {
            $totalAttachmentDurations += $product->total_attachments_durations;
        }

        return $totalAttachmentDurations;
    }

    private function getRandomDemoItems($request, $products)
    {
        if (!$products) {
            return [];
        }
        $flattenDemoVideos = [];
        $products->pluck('publishedDemoItems')->each(function (Collection $demoVideos) use (&$flattenDemoVideos){
            $flattenDemoVideos = array_merge($flattenDemoVideos, $demoVideos->all());
        });

        if(empty($flattenDemoVideos)){
            return [];
        }

        $randomCount = (int)$request->get(
            'random_demo_video_count',
            min(
                config('user.resumes.demo_videos.limit'),
                count($flattenDemoVideos)
            )
        );

        $randomVideos = collect($flattenDemoVideos)->random($randomCount);
        return ProductItemResourceCollection::collection($randomVideos)->toArray($request);
    }

    private function getCommunities($products)
    {
        return $products->pluck('community')->unique('id')->filter(function ($community) {
            if ($community != null) {
//                $community->icon_image = Storage::url($community->icon_image);
                $community->icon = transform_image($this->resource, MediaCollectionEnum::ICON);
                return $community;
            }
        })->toArray();
    }
}
