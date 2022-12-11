<?php

namespace Core\User\Entities;

use App\Utilities\Lang;
use Core\Access\Entities\Role;
use Core\Access\Exceptions\Business\RoleApplicationException;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Modules\LMS\Entities\Product;
use Core\User\Entities\Casts\PersonaMatch;
use Modules\User\Enums\FunnelStatus;
use Core\User\Entities\Casts\UserAnswers;

/**
 * @property-read int id
 * @property-read string email
 * @property-read string password
 * @property-read string mobile
 * @property-read string slug
 * @property-read string code
 * @property-read string real_name
 * @property string display_name
 * @property-read array roles
 * @property-read boolean is_blocked
 * @property-read FunnelStatus funnel_status
 * @property-read FunnelMeta funnel_meta
 * @property-read Badge badges
 * @property UserAnswers $user_answer
 * @property PersonaMatch $persona_match
 * @property-read int wallet_balance
 * @property-read string gender
 * @property-read Carbon birth_date
 * @property-read int city
 * @property-read string activation_key
 * @property-read Meta $meta
 * @property-read int payment_count
 * @property-read int payment_sum
 * @property-read int payment_avg
 * @property-read Carbon last_payment_at
 * @property-read Carbon last_enrollment_at
 * @property-read Carbon last_login_at
 * @property-read Carbon created_at_fa
 * @property-read Carbon created_at
 * @property-read Carbon updated_at
 *
 * relations
 * @property-read \App\Modules\Sale\Cart\Cart[]|\Illuminate\Database\Eloquent\Collection carts
 * @property-read \App\Modules\Gamification\Models\Coin[]|\Illuminate\Database\Eloquent\Collection coins
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\Enrollment\Enrollment[] $enrollments
 *
 * accessor
 * @property-read array permissions
 * @property-read int total_spent
 * @property-read string aff_id
 * @property-read string avatar
 */
class User extends Authenticatable
{
    use HasFactory, HasApiTokens, HasFactory, Notifiable;

    public const SYSTEM_ID = 7;
    public $timestamps = false;
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $dates = [
        'user_registered'
    ];

    protected $casts = [
        'user_answer' => UserAnswers::class,
    ];

    public static function findByEmail(string $email): ?User
    {
        return self::where('email', $email)->first();
    }

    public static function findByMobile(string $mobile): ?User
    {
        return self::where('mobile', $mobile)->first();
    }

    public static function findByCode(string $code): ?User
    {
        return self::where('code', $code)->first();
    }

    public static function findByRole(...$roles)
    {
        return User::whereJsonContains('roles', $roles)->get();
    }

    public static function getTeachers($params = [])
    {
        return self::findByRole('teacher');
    }

    public static function system(): User
    {
        return self::find(0);
    }

    public static function getCrmUsers()
    {
        return User::findByRole(
            'administrator',
            'crm_manager', 'crm_member', 'education_manager',
            'marketing_manager', 'marketing_agent', 'marketing_member',
            'support_manager', 'social_manager', 'teacher'
        );
    }

    public static function generateCode(): string
    {
        $randomGeneratedCode = Str::random(6);
        if (self::findByCode($randomGeneratedCode)) {
            self::generateCode();
        }
        return $randomGeneratedCode;
    }

    public static function generateRandomPassword(): string
    {
        return Str::random(6);
    }

    /*Scopes*/
    public function scopeAdmins($query)
    {
        return $query->whereJsonContains('roles', 'admin');
    }

    /*Relations*/
    public function products()
    {
        return $this->hasMany(Product::class, 'teacher_id');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function utmLog()
    {
        return $this->hasOne(UtmLog::class, 'entity_id')->where('entity', 'user');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'user_id', 'id');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'user_id');
    }

    public function coins()
    {
        return $this->hasMany(Coin::class, 'owner_id');
    }

    public function coinWithdraws()
    {
        return $this->hasMany(CoinWithdraw::class, 'user_id');
    }

    public function mentors()
    {
        return $this->hasMany(Mentor::class, 'user_id');
    }

    /*Methods*/
    public function can($abilities, $arguments = [])
    {
        return in_array($abilities, $this->permissions);
    }

    public function isAManager(): bool
    {
        return $this->hasRole(['administrator', 'marketing_manager', 'marketing_agent', 'education_manager']);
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

    public function mobileVerified(): bool
    {
        return $this->getMetaAsArray()['mobile_verified'] ?? false;
    }

    public function emailVerified(): bool
    {
        return $this->getMetaAsArray()['email_verified'] ?? false;
    }

    public function hasRole(string|array $role): bool
    {
        return in_array($role, $this->roles);
    }

    public function verifyEmail()
    {
        $meta = $this->getMetaAsArray();
        $meta['email_verified'] = true;
        $this->attributes['meta'] = json_encode($meta);

        return $this;
    }

    public function verifyMobile()
    {
        $meta = $this->getMetaAsArray();
        $meta['mobile_verified'] = true;
        $this->attributes['meta'] = json_encode($meta);

        return $this;
    }

    public function daysFromRegisterDate(): int
    {
        return Carbon::now()->diffInDays($this->user_registered);
    }

    public function otpExpired(): bool
    {
        $otpExpiresAt = $this->getMetaAsArray()['otp_expires_at'] ?? null;
        if (is_null($otpExpiresAt)) {
            return true;
        }
        return Carbon::parse($this->getMetaAsArray()['otp_expires_at'])->lt(Carbon::now());
    }

    /*Accessors*/
    public function setOTPAttribute(int $otp)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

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
        $createdAtInPersian = verta($this->attributes['created_at']);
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
