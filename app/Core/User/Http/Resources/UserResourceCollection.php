<?php

namespace App\Core\User\Http\Resources;

use App\Modules\HR\Shared\Http\Resources\EmployeeResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResourceCollection extends JsonResource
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
            'permissions' => $this->permissions,
            'activation_key' => $this->activation_key,
            'avatar_url' => $this->avatar_url,
            'avatar_lg_url' => str_replace('s=80', 's=580', $this->avatar_url),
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
            'employee' => new EmployeeResourceCollection($this->employee),
            'resume' => new UserResumeCollection($this->resume),
            'resume_uri' => $this->getResumeUri($this, $this->resume),
        ];
    }

    private function getResumeUri($user, $resume): string
    {
        return sprintf("%s/%s", $resume->type, $user->slug);
    }
}
