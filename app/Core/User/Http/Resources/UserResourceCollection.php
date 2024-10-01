<?php

namespace App\Core\User\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Http\Resources\EmployeeResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property User $resource */
class UserResourceCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'email' => $this->resource->email,
            'username' => $this->resource->username,
            'national_code' => $this->resource->national_code,
            'password' => $this->resource->password,
            'mobile' => $this->resource->mobile,
            'slug' => $this->resource->slug,
            'code' => $this->resource->code,
            'real_name' => $this->resource->real_name,
            'display_name' => $this->resource->display_name,
            'full_name' => $this->resource->full_name,
            'roles' => $this->resource->roles,
            'is_blocked' => $this->resource->is_blocked,
            'funnel_status' => $this->resource->funnel_status,
            'funnel_meta' => $this->resource->funnel_meta,
            'badges' => $this->resource->badges,
            'user_answers' => $this->resource->user_answers,
            'persona_match' => $this->resource->persona_match,
            'wallet_balance' => $this->resource->wallet_balance,
            'gender' => $this->resource->gender,
            'birth_date' => $this->resource->birth_date,
            'city' => $this->resource->city,
            'permissions' => $this->resource->permissions,
            'activation_key' => $this->resource->activation_key,
//            'avatar_url' => $this->resource->avatar_url,
//            'avatar_lg_url' => $this->resource->avatar_lg_url,
            'avatar' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE),
            'meta' => $this->resource->meta,
            'payment_count' => $this->resource->payment_count,
            'payment_sum' => $this->resource->payment_sum,
            'payment_avg' => $this->resource->payment_avg,
            'last_payment_at' => $this->resource->last_payment_at,
            'last_enrollment_at' => $this->resource->last_enrollment_at,
            'last_login_at' => $this->resource->last_login_at,
            'last_active_at' => $this->resource->last_active_at,
            'created_at_fa' => $this->resource->created_at_fa,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
            'remember_token' => $this->resource->remember_token,
            'employee' => new EmployeeResourceCollection($this->resource->employee),
            'resume' => new UserResumeCollection($this->resource->resume),
        ];
    }
}
