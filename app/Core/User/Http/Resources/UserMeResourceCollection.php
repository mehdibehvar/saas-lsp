<?php

namespace App\Core\User\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Modules\HR\Shared\Http\Resources\EmployeeResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class UserMeResourceCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'username' => $this->username,
            'national_code' => $this->national_code,
            'password' => $this->password,
            'mobile' => $this->mobile,
            'slug' => $this->slug,
            'code' => $this->code,
            'real_name' => $this->real_name,
            'display_name' => $this->display_name,
            'full_name' => $this->full_name,
            'roles' => $this->roles,
            'is_blocked' => $this->is_blocked,
            'funnel_status' => $this->funnel_status,
            'funnel_meta' => $this->funnel_meta,
            'badges' => $this->badges,
            'user_answers' => $this->user_answers,
            'persona_match' => $this->persona_match,
            'wallet_balance' => $this->wallet_balance,
            'gender' => $this->gender,
            'birth_date' => $this->birth_date,
            'city' => $this->city,
            'activation_key' => $this->activation_key,
            'avatar' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE),
            'meta' => $this->meta,
            'payment_count' => $this->payment_count,
            'payment_sum' => $this->payment_sum,
            'payment_avg' => $this->payment_avg,
            'last_payment_at' => $this->last_payment_at,
            'last_enrollment_at' => $this->last_enrollment_at,
            'last_login_at' => $this->last_login_at,
            'last_active_at' => $this->last_active_at,
            'created_at_fa' => $this->created_at_fa,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'remember_token' => $this->remember_token,
            'cart_items_count' => $this->cart_items_count,
            'employee' => isset($this->resource->toArray()['employee']) ? new EmployeeResourceCollection($this->employee) : null,
            'positions_name_en' => $this->positions_name_en ?? [],
            'permissions' => $this->permissions,
        ];
    }
}
