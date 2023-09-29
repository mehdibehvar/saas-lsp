<?php

namespace App\Core\User\Http\Resources\Api\V1;

use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'type' => $this->type,
            'supertype' => $this->supertype,
            'age_range' => $this->age_range,
            'support_type' => $this->support_type,
            'slug' => $this->slug,
            'title' => $this->title,
            'stream_service' => $this->stream_service,
            'stream_id' => $this->stream_id,
            'starts_at' => $this->starts_at,
            'category_id' => $this->category_id,
            'pre_reqs' => $this->pre_reqs,
            'tags' => $this->tags,
            'gift_products' => $this->gift_products,
            'teachers' => $this->teachers,
            'mentors' => $this->mentors,
            'estimated_time' => $this->estimated_time,
            'faculty' => $this->faculty,
            'price' => $this->price,
            'max_discount_percent' => $this->max_discount_percent,
            'status' => $this->status,
            'is_on_sale' => $this->is_on_sale,
            'interviewer_ids' => $this->interviewer_ids,
            'persona_ids' => $this->persona_ids,
            'period_months' => $this->period_months,
            'free_access' => $this->free_access,
            'required_interview' => $this->required_interview,
            'is_downloadable' => $this->is_downloadable,
            'sale_days' => $this->sale_days,
            'cycle_days' => $this->cycle_days,
            'color' => $this->color,
            'icon_single_color' => $this->icon_single_color,
            'icon_multi_color' => $this->icon_multi_color,
            'creator_id' => $this->creator_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'items_count' => count($this->publishedItems),
        ];

        if($request->get('with-user-progress')){
            $data['progress_in_items'] = $this->calculateProgressInItems($request->user()->id, $this->id);
        }

        return $data;
    }

    private function calculateProgressInItems(int $userId, int $productId): array
    {
        $enrollment = Enrollment::findByUserAndProduct($userId, $productId);

        return [
            'items_count' => ProductItem::query()
                ->where('product_id', $productId)
                ->whereNotIn('type', [ProductItemType::Heading, ProductItemType::Chapter])
                ->whereNotNull('published_at')
                ->count(),
            'logs_count' => EnrollmentLog::query()
                ->where('enrollment_id', $enrollment->id)
                ->where('user_id', $userId)
                ->whereNull('progress_percent')
                ->count(),
        ];
    }
}
