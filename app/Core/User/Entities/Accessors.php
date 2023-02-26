<?php

namespace App\Core\User\Entities;

use App\Core\Access\Entities\Role;
use App\Core\General\Utilities\Lang;
use App\Core\Access\Exceptions\Business\RoleApplicationException;
use Illuminate\Support\Carbon;

class Accessors
{
    public function __construct(private User $user)
    {
    }

    public function setOTPAttribute(int $otp)
    {
        $meta = json_decode($this->user->attributes['meta'] ?? '', true) ?? [];

        $meta['otp'] = $otp;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function setOTPExpiresAtAttribute(Carbon $otpExpiresAt)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['otp_expires_at'] = $otpExpiresAt->format('Y-m-d h:i:s');

        $this->attributes['meta'] = json_encode($meta);
    }

    public function setMobileVerifiedAttribute(bool $verified)
    {
        $meta = $this->getMetaAsArray();
        $meta['mobile_verified'] = $verified;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function setRoles(array $newRoles): self
    {
        $roles = $this->roles;
        foreach ($newRoles as $role) {
            if (!Role::where('name', $role)->first()) {
                throw RoleApplicationException::roleDoesNotExist();
            }
            if (!in_array($role, $roles)) {
                $roles[] = $role;
            }
        }

        $this->attributes['roles'] = json_encode($roles);

        return $this;
    }

    public function getResumeUrlAttribute()
    {
        if ($this->hasRole('teacher'))
            return site_url("teacher/{$this->user_login}");
        elseif ($this->hasRole('mentor'))
            return site_url("mentor/{$this->user_login}");
        else
            return site_url("cv/{$this->user_login}");
    }

    public function getAvatarAttribute()
    {
        $custom_avatar = $this->get_meta('u_avatar');
        if (Validation::is_valid_url($custom_avatar))
            return $custom_avatar;
        return get_avatar_url($this->user_email);
    }

    public function getOTPAttribute()
    {
        return $this->getMetaAsArray()['otp'] ?? '';
    }

    public function getOTPExpiresAtAttribute(): Carbon
    {
        return Carbon::parse($this->getMetaAsArray()['otp_expires_at']);
    }

    public function getTotalSpentAttribute(): int
    {
        return 0;
    }

    public function getFirstNameAttribute(): string
    {
        return firstname($this->display_name);
    }

    public function getLastNameAttribute(): string
    {
        return lastname($this->display_name);
    }

    public function getAffIdAttribute(): string
    {
        return get_user_meta($this->getKey(), 'aff_id', true);
    }

    public function getRolesNamesAttribute(): array
    {
        global $wp_roles;
        $user_meta = get_userdata($this->getKey());
        return array_map(function ($role) use ($wp_roles) {
            return $wp_roles->role_names[$role];
        }, $user_meta->roles);
    }

    public function getRolesAttribute(): array
    {
        return json_decode($this->attributes['roles'] ?? '', true) ?? [];
    }

    public function getRolesInStringAttribute(): string
    {
        return implode(', ', $this->getRolesAttribute());
    }

    public function getPermissionsAttribute(): array
    {
        $roles = $this->roles;

        $permissions = [];
        foreach ($roles as $role) {
            $permissions += Role::where('name', $role)->first()->permissions;
        }
        return $permissions;
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        $createdAtInPersian = verta($this->user->attributes['created_at']);
        $day = Lang::toPersian($createdAtInPersian->format('%d'));
        $month = $createdAtInPersian->format('%B');
        $year = Lang::toPersian($createdAtInPersian->format('%Y'));

        return sprintf("%s %s %s", $day, $month, $year);
    }

    private function getMetaAsArray(): array
    {
        return json_decode($this->attributes['meta'] ?? '', true) ?? [];
    }
}
