<?php

namespace App\Core\User\Http\Resources;

use App\Core\User\Entities\Resume;
use App\Modules\LMS\Product\Http\Resources\ProductItemResourceCollection;
use App\Modules\LMS\Product\Http\Resources\ProductsWithDemoItemResourceCollection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FacultyMemberResourceCollection extends JsonResource
{
    public function __construct($resource, private $user, private ?Resume $resume = null, private $products = null)
    {
        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return [
            'user' => [
                'avatar_url' => [
                    'small' => $this->user->avatar_url,
                    'large' => str_replace('s=80', 's=200', $this->user->avatar_url),
                ],
                'slug' => $this->user->slug,
            ],
            'resume' => $this->resume ? (new UserResumeCollection($this->resume)) : null,
            'faculty' => !is_null($this->resource) ? [
                'id' => $this->id,
                'user_id' => $this->user_id,
                'type' => $this->type,
                'status' => $this->faculrt_status,
                'quality_score' => $this->quality_score,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ] : [],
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
                $community->icon_image = Storage::url($community->icon_image);
                return $community;
            }
        })->toArray();
    }
}
