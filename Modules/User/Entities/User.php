<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Modules\Product\Entities\Product;

/**
 * @property-read int ID
 * @property-read string user_login
 * @property-read string user_nicename
 * @property-read string user_email
 * @property-read string user_url
 * @property-read string display_name
 * @property-read \Illuminate\Support\Carbon user_registered
 *
 * relations
 * @property-read \App\Modules\Sale\Cart\Cart[]|\Illuminate\Database\Eloquent\Collection carts
 * @property-read \App\Modules\Gamification\Models\Coin[]|\Illuminate\Database\Eloquent\Collection coins
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\Enrollment\Enrollment[] $enrollments
 *
 * accessor
 * @property-read int total_spent
 * @property-read string mobile
 * @property-read string aff_id
 * @property-read string avatar
 */
class User extends Model
{
    use HasFactory;
    public const SYSTEM_ID = 7;
    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $dates = [
        'user_registered'
    ];

    protected static function newFactory()
    {
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'teacher_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    public function updatePassword(string $newPassword)
    {
        $this->password = Hash::make($newPassword);
        $this->save();
    }

    public function updateEmail(string $email)
    {
        $this->email = $email;
        $this->save();
    }

    public function utm_log()
    {
        return $this->hasOne(UtmLog::class, 'entity_id')->where('entity', 'user');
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

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'user_id', 'ID');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'user_id');
    }

    public static function findByUsername(string $username): ?User
    {
        return self::where('user_login', $username)->first();
    }

    public static function findByEmail(string $email): ?User
    {
        return self::where('email', $email)->first();
    }

    public static function findByMobile(string $mobile): ?User
    {
        return self::where('mobile', $mobile)->first();
    }

    public static function get_usermetas($user_id)
    {
        $metas = new \stdClass();
        if (!$user_id)
            return $metas;
        $has_array_values = ['u_experience_items', 'teacher_demo_videos'];
        foreach (get_user_meta($user_id) as $metakey => $metavalue) {
            if (in_array($metakey, $has_array_values)) {
                $value_arr = unserialize($metavalue[0]);
                if ($value_arr) {
                    $metas->{$metakey} = delete_empty_values($value_arr);
                } else {
                    $metas->{$metakey} = '';
                }
            } else {
                $metas->{$metakey} = $metavalue[0] ?? '';
            }
        }
        return $metas;
    }

    public function getTotalSpentAttribute(): int
    {
        return 0;
    }

    public function getMobileAttribute(): string
    {
        return get_user_meta($this->getKey(), 'u_mobile', true);
    }

    public function getSlugAttribute(): string
    {
        return get_user_meta($this->getKey(), 'u_slug', true);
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
        $user_meta = get_userdata($this->getKey());
        return $user_meta->roles;

    }

    public function hasRole(string $role): bool
    {
        return in_array($role, (array)$this->roles);
    }

    public function verifyMobileNumber(string $mobile_number)
    {
        $this->mobile = $mobile_number;
        $this->save();
    }

    public function set_roles(array $new_roles)
    {
        $user = new \WP_User($this->getKey());
        $wp_roles = array_keys(wp_roles()->role_names);
        foreach ($wp_roles as $wp_role) {
            if (in_array($wp_role, $new_roles)) {
                $user->add_role($wp_role);
                continue;
            }
            $user->remove_role($wp_role);
        }
    }


    public function coins(): HasMany
    {
        return $this->hasMany(Coin::class, 'owner_id');
    }

    public function coinWithdraws(): HasMany
    {
        return $this->hasMany(CoinWithdraw::class, 'user_id');
    }

    public static function system(): User
    {
        return self::find(0);
    }

    public function daysFromRegisterDate(): int
    {
        return Carbon::now()->diffInDays($this->user_registered);
    }

    public function mentors(): HasMany
    {
        return $this->hasMany(Mentor::class, 'user_id');
    }

    public static function getTeachers($params = [])
    {
        $args = array_merge($params, ['role__in' => ['teacher']]); // 'search_columns'=>['user_login','user_email','display_name']
        $wp_teachers = get_users($args);
        $ids = [];
        foreach ($wp_teachers as $t)
            $ids[] = $t->ID;

        return self::whereIn('ID', $ids)->get();
    }

    public static function getCrmUsers($return_type = 'object') // object|ids
    {
        $users = User::findByRole(
            'administrator',
            'crm_manager', 'crm_member', 'education_manager',
            'marketing_manager', 'marketing_agent', 'marketing_member',
            'support_manager', 'social_manager', 'teacher'
        );

        if ($return_type == 'object')
            return $users;

        $ids = [];
        foreach ($users as $u)
            $ids[] = $u->ID;
        return $ids;
    }

    public function get_meta($key)
    {
        return get_user_meta($this->ID, $key, true);
    }

    public static function findByRole(...$roles)
    {
        return get_users(['role__in' => $roles]);
    }

    public function set_meta($key, $value)
    {
        return update_user_meta($this->ID, $key, $value);
    }
}
