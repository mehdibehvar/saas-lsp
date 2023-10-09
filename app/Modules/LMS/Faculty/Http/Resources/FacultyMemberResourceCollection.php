<?php

namespace App\Modules\LMS\Faculty\Http\Resources;

use App\Core\User\Entities\Resume;
use App\Core\User\Http\Resources\UserResumeCollection;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;
use App\Modules\LMS\Product\Http\Resources\ProductsWithDemoItemResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class FacultyMemberResourceCollection extends JsonResource
{
    public function __construct($resource, private $products = null, private ?Resume $resume)
    {
        parent::__construct($resource);
    }

    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'type' => $this->type,
            'status' => $this->status,
            'quality_score' => $this->quality_score,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if ($this->resume) {
            $data['resume'] = new UserResumeCollection($this->resume);
        }

        if ($this->products) {
            $data['products'] = ProductsWithDemoItemResourceCollection::collection($this->products);
            $data['products_total_duration'] = $this->getTotalOfAllProductAttachmentDuration();
        }

        return $data;
    }


    private function getTotalOfAllProductAttachmentDuration(): int
    {
        $totalAttachmentDurations = 0;
        if (!$this->products) {
            return $totalAttachmentDurations;
        }

        foreach ($this->products as $product) {
            $totalAttachmentDurations += $product->total_attachments_durations;
        }

        return $totalAttachmentDurations;
    }
}
