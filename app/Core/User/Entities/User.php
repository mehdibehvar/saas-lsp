<?php

namespace App\Core\User\Entities;

use App\Core\Access\Events\UserPositionUpdated;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Bank\Entities\BankAccount;
use App\Core\Location\Entities\Address;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Conversation\Entities\Pivot\ConversationUserPivot;
use App\Modules\Messenger\Message\Entities\Message;
use Creativeorange\Gravatar\Facades\Gravatar;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\CMS\Entities\Post;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\HasApiTokens;
use App\Core\Access\Entities\Role;
use App\Core\General\Utilities\Lang;
use Illuminate\Support\Facades\Hash;
use App\Modules\LMS\QC\Entities\Note;
use App\Core\Notification\Traits\Notifiable;
use App\Core\User\Entities\Casts\UserAnswers;
use App\Core\User\Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Core\Access\Exceptions\Business\RoleApplicationException;
use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\Messenger\React\Contracts\ReactsInterface as MessengerReactsInterface;
use App\Modules\Messenger\Report\Contracts\ReportsInterface as MessengerReportsInterface;
use App\Modules\Messenger\React\Traits\Reacts as MessengerReacts;
use App\Modules\Messenger\Report\Traits\Reports as MessengerReports;

/**
 * @property-read int id
 * @property string email
 * @property string password
 * @property string mobile
 * @property string slug
 * @property string code
 * @property string real_name
 * @property string display_name
 * @property array roles
 * @property boolean is_blocked
 * @property FunnelStatus funnel_status
 * @property FunnelMeta funnel_meta
 * @property Badge badges
 * @property UserAnswers $user_answer
 * @property \App\Core\User\Entities\Casts\PersonaMatch $persona_match
 * @property int wallet_balance
 * @property string gender
 * @property Carbon birth_date
 * @property int city
 * @property string activation_key
 * @property Meta $meta
 * @property int payment_count
 * @property int payment_sum
 * @property int payment_avg
 * @property Carbon last_payment_at
 * @property Carbon last_enrollment_at
 * @property Carbon last_login_at
 * @property Carbon created_at_fa
 * @property Carbon created_at
 * @property Carbon updated_at
 *
 * accessor
 * @property-read array permissions
 * @property-read int total_spent
 * @property-read string aff_id
 * @property-read string avatar
 */
class User extends Authenticatable implements MessengerReactsInterface, MessengerReportsInterface
{
    use HasFactory,
        HasApiTokens,
        MessengerReacts,
        MessengerReports,
        Notifiable,
        HasAttachment;

    public const SYSTEM_ID = 7;
    public $timestamps = false;
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $dates = [
        'user_registered'
    ];

    protected $casts = [
        'user_answer' => UserAnswers::class,
        'permissions' => 'array',
        'last_active_at' => 'datetime',
    ];

    protected static function newFactory()
    {
        return UserFactory::new();
    }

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
        return User::findByRole('crm_manager', 'crm_member');
    }

    public static function generateCode(): string
    {
        $randomGeneratedCode = Str::random(6);
        if (self::findByCode($randomGeneratedCode)) {
            self::generateCode();
        }
        return $randomGeneratedCode;
    }

    public static function updateUserRolesWhoHasThePosition(Position $position, $roles): void
    {
        $employees = Employee::with('user')->where('position_id', $position->id)->get();

        foreach ($employees as $employee) {
            UserPositionUpdated::dispatch($employee->user->id, $roles);
        }
    }

    public static function generateRandomPassword(): string
    {
        return Str::random(6);
    }

    public static function getForSelect()
    {
        return self::query()->select('id', 'email', 'display_name')->get()->toArray();
    }

    /*Scopes*/
    public function scopeAdmins($query)
    {
        return $query->whereJsonContains('roles', 'admin');
    }

    /*Relations*/
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'creator_id');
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

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'messenger_conversations_users')
            ->withPivot([
                'is_admin',
                'permissions',
                'status',
                'latest_delivery_at',
                'latest_seen_at',
            ])
            //->has('messages')
            ->using(ConversationUserPivot::class)
            ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /*Methods*/
    public function regeneratePermissions()
    {

    }

    public function hasAccess(string $permission, string $module)
    {
        return has_access($permission, $module);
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

    public function hasRole(string|array $role, $operator = 'or'): bool
    {
        if ($operator == 'or') {
            foreach ((array)$role as $roleItem) {
                if (in_array($roleItem, $this->roles)) {
                    return true;
                }
            }

            return false;
        }

        foreach ((array)$role as $roleItem) {
            if (!in_array($roleItem, $this->roles)) {
                return false;
            }
        }

        return true;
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

    public function canResetPassword()
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return isset($meta['allow_to_password_reset']) && Carbon::parse($meta['allow_to_password_reset']) >= now();
    }

    public function allowToPasswordReset()
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];
        $meta['allow_to_password_reset'] = now()->addHour()->format('Y-m-d h:i:s');
        $this->attributes['meta'] = json_encode($meta);
    }

    public function disallowToPasswordReset()
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];
        unset($meta['allow_to_password_reset']);
        $this->attributes['meta'] = json_encode($meta);
    }

    public function addResumeBanner(Attachment $attachment): self
    {
        $meta = $this->getMetaAsArray();
        $meta['resume_banner'] = Storage::url($attachment->url);

        $this->meta = json_encode($meta);

        return $this;
    }

    public function addProfileImage(Attachment $attachment): self
    {
        $this->attributes['avatar_url'] = Storage::url($attachment->url);

        return $this;
    }

    /*Accessors*/

    public function getAvatarAttribute()
    {
        $meta = $this->getMetaAsArray();

        if (isset($meta['avatar'])) {
            return $meta['avatar'];
        }

        return Gravatar::get($this->attributes['email']);
    }

    public function setOTPAttribute(int $otp): void
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['otp'] = $otp;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function setOTPExpiresAtAttribute(Carbon $otpExpiresAt): void
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['otp_expires_at'] = $otpExpiresAt->format('Y-m-d h:i:s');

        $this->attributes['meta'] = json_encode($meta);
    }

    public function setMobileVerifiedAttribute(bool $verified): void
    {
        $meta = $this->getMetaAsArray();
        $meta['mobile_verified'] = $verified;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function setRoles(array $newRoles): self
    {
        $roles = $this->roles;
        foreach ($newRoles as $role) {
            if (!Role::where('name_en', $role)->first()) {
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

    public function getCreatedAtInPersianAttribute(): string
    {
        $createdAtInPersian = verta($this->attributes['created_at']);
        $day = Lang::toPersian($createdAtInPersian->format('%d'));
        $month = $createdAtInPersian->format('%B');
        $year = Lang::toPersian($createdAtInPersian->format('%Y'));

        return sprintf("%s %s %s", $day, $month, $year);
    }

    public function getAvatarUrlAttribute($value)
    {
        if (is_null($value)) {
            return is_null($this->attributes['email']) ? $value : Gravatar::get($this->attributes['email']);
        }

        return $value;
    }

    private function getMetaAsArray(): array
    {
        return json_decode($this->attributes['meta'] ?? '', true) ?? [];
    }
}
