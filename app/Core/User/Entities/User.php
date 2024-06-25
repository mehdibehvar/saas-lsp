<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Entities;

use App\Core\Access\Entities\Role;
use App\Core\Access\Exceptions\Business\RoleApplicationException;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Bank\Entities\BankAccount;
use App\Core\BPMS\Traits\HasTask;
use App\Core\General\Utilities\Lang;
use App\Core\Location\Entities\Address;
use App\Core\Location\Entities\City;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Notify\Traits\Notifiable;
use App\Core\User\Database\Factories\UserFactory;
use App\Core\User\Entities\Casts\PersonaMatch;
use App\Core\User\Entities\Casts\UserAnswers;
use App\Core\User\Services\UserSlugService;
use App\Models\Contracts\BaseModelContract;
use App\Models\Traits\CustomRelations;
use App\Modules\Calendar\Entities\Occasion;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Jobs\UpdateUserPostComments;
use App\Modules\HLMS\Traits\HasHlmsCourse;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\QC\Entities\Note;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Conversation\Entities\Pivot\ConversationUserPivot;
use App\Modules\Messenger\Message\Entities\Message;
use App\Modules\Messenger\Report\Contracts\ReportsInterface as MessengerReportsInterface;
use App\Modules\Messenger\Report\Traits\Reports as MessengerReports;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Traits\HasCart;
use App\Modules\Shop\Entities\Order as ShopOrder;
use App\Modules\Support\Entities\Reply;
use Creativeorange\Gravatar\Facades\Gravatar;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Qirolab\Laravel\Reactions\Contracts\ReactsInterface;
use Qirolab\Laravel\Reactions\Traits\Reacts;

/**
 * @property int          $id
 * @property string       $email
 * @property string       $username
 * @property string       $national_code
 * @property string       $password
 * @property string       $mobile
 * @property string       $slug
 * @property string       $code
 * @property string       $real_name
 * @property string       $display_name
 * @property string       $full_name
 * @property array        $roles
 * @property bool         $is_blocked
 * @property FunnelMeta   $funnel_meta
 * @property Badge        $badges
 * @property UserAnswers  $user_answer
 * @property PersonaMatch $persona_match
 * @property int          $wallet_balance
 * @property string       $gender
 * @property Carbon       $birth_date
 * @property int          $city
 * @property string       $activation_key
 * @property string       $avatar_url
 * @property array        $meta
 * @property int          $payment_count
 * @property int          $payment_sum
 * @property int          $payment_avg
 * @property Carbon       $last_payment_at
 * @property Carbon       $last_enrollment_at
 * @property Carbon       $last_login_at
 * @property Carbon       $created_at_fa
 * @property Carbon       $created_at
 * @property Carbon       $updated_at
 *
 * accessor
 * @property Position                 $position
 * @property array                    $permissions
 * @property int                      $total_spent
 * @property string                   $aff_id
 * @property Collection|Enrollment[]  $enrollments
 * @property Collection|UserSetting[] $userSettings
 * @property Collection|Cart[] $cards
 */
class User extends Authenticatable implements BaseModelContract, ReactsInterface, MessengerReportsInterface, HasCoreMedia
{
    use HasApiTokens;
    use HasAttachment;
    use HasCart;
    use HasFactory;
    use HasHlmsCourse;
    use HasTask;
    use MessengerReports;
    use Notifiable;
    use Reacts;
    use SoftDeletes;
    use InteractsWithCoreMedia;
    use CustomRelations;

    public const SYSTEM_ID = 7;

    protected $guarded = [];

    protected $primaryKey = 'id';

    protected $hidden = ['password'];

    protected $dates = [
        'user_registered'
    ];

    protected $casts = [
        'user_answer'    => UserAnswers::class,
        'permissions'    => 'array',
        'last_active_at' => 'datetime',
        'created_at'     => 'datetime',
        'meta'           => 'array',
    ];

    public array $protectedFields = [
        'email',
        'username',
        'national_code',
        'password',
        'mobile',
        'slug',
        'real_name',
        'display_name',
        'birth_date',
        'avatar_url',
        'remember_token',
    ];

    protected $appends = [
        'full_name',
        'mobile_verified',
        'email_verified',
    ];

    public static function new(array $data): self
    {
        $createdUser = self::query()
            ->create([
                'mobile'        => $data['mobile']        ?? null,
                'email'         => $data['email']         ?? null,
                'national_code' => $data['national_code'] ?? null,
                'username'      => $data['username']      ?? null,
                'display_name'  => $data['name']          ?? ($data['display_name'] ?? $data['real_name'] ?? null),
                'real_name'     => $data['real_name']     ?? ($data['name'] ?? $data['display_name'] ?? null),
                'password'      => isset($data['password']) ? Hash::make($data['password']) : null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ])
        ;

        UpdateUserPostComments::dispatch($createdUser);

        return $createdUser;
    }

    public static function findByEmail(string $email): ?self
    {
        return self::where('email', $email)->first();
    }

    public static function findByMobile(string $mobile): ?self
    {
        return self::where('mobile', $mobile)->first();
    }

    public static function findByCode(string $code): ?self
    {
        return self::where('code', $code)->first();
    }

    public static function findByRole(...$roles)
    {
        return self::whereJsonContains('roles', $roles)->get();
    }

    public static function findByPosition(array $ids)
    {
        $userIds = Employee::query()
            ->where(static function ($query) use ($ids): void {
                $query->whereIn('position_id', $ids)
                    ->orWhere(static function (Builder $query) use ($ids): void {
                        foreach ($ids as $id) {
                            $query->orWhereJsonContains('other_positions', "{$id}");
                        }
                    })
                ;
            })
            ->pluck('user_id')
            ->toArray()
        ;

        return null !== $userIds ? self::query()->findMany($userIds) : null;
    }

    public static function getTeachers($params = [])
    {
        return self::findByRole('teacher');
    }

    public static function system(): self
    {
        return self::find(0);
    }

    public static function getCrmUsers()
    {
        $position    = Position::where('name_en', 'crm_manager')->first();
        $employeeIds = Employee::where('position_id', $position->id)->pluck('id');

        return self::findMany($employeeIds);
    }

    public static function updateUserRolesWhoHasThePosition(Position $position, $roles): void
    {
        $employees = Employee::with('user')->where('position_id', $position->id)->get();

        foreach ($employees as $employee) {
            (new EmployeeService($employee->user, EmployeeDTO::fromRequest(Request::capture())))
                ->assignPermissions($roles)
            ;
        }
    }

    public static function generateRandomPassword(): string
    {
        return Str::random(6);
    }

    public static function getForSelect(?string $searchKey = null)
    {
        return self::query()
            ->search($searchKey)
            ->select(['id', 'email', 'display_name'])
            ->paginate(config('pagination.default_per_page'))->toArray()
        ;
    }

    public static function generateCodeWithId(int|null $id)
    {
        if(is_null($id)) {
            $lastID      = DB::select("SHOW TABLE STATUS LIKE 'users'");
            $id = $lastID[0]->Auto_increment;
        }

        return strtolower(Str::random(4)) . $id . strtolower(Str::random(6));
    }

    public function hasMobile(): bool
    {
        return null !== $this->mobile;
    }

    public function hasEmail(): bool
    {
        return null !== $this->email;
    }

    public function generateCode()
    {
        return static::generateCodeWithId($this->id);
    }

    public function getDefaultUsername()
    {
        return $this->email ?? ($this->mobile ?? ($this->national_code ?? "user{$this->id}"));
    }

    public function getDefaultDisplayName()
    {
        return 'کاربر';
    }

    public function assignDefaultPosition(): void
    {
        $defaultPosition = setting('default_position', 'user');
        $position        = Position::query()
            ->where('name_en', '=', $defaultPosition)
            ->first()
        ;
        Employee::query()->updateOrCreate([
            'user_id' => $this->id,
        ], [
            'full_name'     => $this->full_name,
            'salary'        => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status'        => EmployeeStatus::Hired->value,
            'position_id'   => $position->id,
        ]);
    }

    public function hasPosition(array | string $positionName): bool
    {
        if (\is_array($positionName)) {
            $positionIds = Position::query()->whereIn('name_en', $positionName)->pluck('id')->toArray();

            return null !== Employee::findByUserAndPosition($this->id, $positionIds);
        }

        $positionId = Position::query()->where('name_en', $positionName)->first()?->id;

        return null !== Employee::findByUserAndPosition($this->id, [$positionId]);
    }

    public function updateDescription($description)
    {
        $this->addMeta('description', $description);

        return $this;
    }

    // Scopes
    public function scopeAdmins($query)
    {
        return $query->whereJsonContains('roles', 'admin');
    }

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query
            ->where(static function (Builder $query) use ($searchKey, $inClient): void {
                $query
                    ->when(!$inClient, static function (Builder $query) use ($searchKey): void {
                        $query->orWhere('id', '=', $searchKey);
                    })
                    ->orWhere('mobile', 'like', "%{$searchKey}%")
                    ->orWhere('email', 'like', "%{$searchKey}%")
                    ->orWhere('display_name', 'like', "%{$searchKey}%")
                    ->orWhere('real_name', 'like', "%{$searchKey}%")
                    ->orWhere('slug', 'like', "%{$searchKey}%")
                    ->orWhere('city', 'like', "%{$searchKey}%")
                ;
            })
        ;
    }

    /*Relations*/
    public function productFaculty(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'lms_product_faculty', 'user_id', 'product_id')
            ->withPivot(['type', 'level', 'is_main', 'share'])
            ->withTimestamps();
    }

    //TODO remove this relation after run migration
    public function faculty(): HasOne
    {
        return $this->hasOne(Faculty::class, 'user_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'creator_id');
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Cart::class, 'user_id', 'id');
    }
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'user_id', 'id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'user_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function occasions(): HasMany
    {
        return $this->hasMany(Occasion::class);
    }

    public function resume(): HasOne
    {
        return $this->hasOne(Resume::class)->orderByDesc('id');
    }

    public function bankAccounts(): HasMany
    {
        return $this->hasMany(BankAccount::class);
    }

    public function shopOrders(): HasMany
    {
        return $this->hasMany(ShopOrder::class, 'user_id');
    }

    // Since the name of our column is "city", the suffix "Model" was added to avoid conflict.
    public function cityModel()
    {
        return $this->belongsTo(City::class, 'city');
    }

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'messenger_conversations_users')
            ->withPivot([
                'is_admin',
                'permissions',
                'status',
                'latest_delivery_at',
                'latest_seen_at',
            ])
            // ->has('messages')
            ->using(ConversationUserPivot::class)
            ->withTimestamps()
        ;
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    // Methods
    public function regeneratePermissions(): void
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

    public function updatePassword(string $newPassword): void
    {
        $this->password = Hash::make($newPassword);
        $this->save();
    }

    public function updateEmail(string $email): void
    {
        $this->email = $email;
        $this->save();
    }

    /**
     * Get the user's first name.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function mobileVerified(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->meta['mobile_verified'] ?? false,
        );
    }

    /**
     * Get the user's first name.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function emailVerified(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->meta['email_verified'] ?? false,
        );
    }

    public function hasRole(array|string $role, $operator = 'or'): bool
    {
        if ('or' === $operator) {
            foreach ((array) $role as $roleItem) {
                if (\in_array($roleItem, $this->roles, true)) {
                    return true;
                }
            }

            return false;
        }

        foreach ((array) $role as $roleItem) {
            if (!\in_array($roleItem, $this->roles, true)) {
                return false;
            }
        }

        return true;
    }

    public function verifyEmail()
    {
        $this->addMeta('email_verified', true);

        return $this;
    }

    public function unVerifyEmail()
    {
        $this->unsetMeta('email_verified');

        return $this;
    }

    public function verifyMobile()
    {
        $this->addMeta('mobile_verified', true);

        return $this;
    }

    public function unVerifyMobile()
    {
        $this->unsetMeta('mobile_verified');

        return $this;
    }

    public function daysFromRegisterDate(): int
    {
        return Carbon::now()->diffInDays($this->user_registered);
    }

    public function otpExpired(): bool
    {
        $otpExpiresAt = $this->meta['otp_expires_at'] ?? null;

        return !$otpExpiresAt || Carbon::parse($otpExpiresAt)->lt(Carbon::now());
    }

    public function canResetPassword()
    {
        return isset($this->meta['allow_to_password_reset']) && Carbon::parse($this->meta['allow_to_password_reset'])
            ->gt(Carbon::now())
        ;
    }

    public function allowToPasswordReset()
    {
        $this->addMeta('allow_to_password_reset', now()->addHour()->format('Y-m-d H:i:s'));

        return $this;
    }

    public function disallowToPasswordReset()
    {
        $this->unsetMeta('allow_to_password_reset');

        return $this;
    }

    public function addResumeBanner(Attachment $attachment): self
    {
        $this->addMeta('resume_banner', Storage::url($attachment->url));

        return $this;
    }

    public function addProfileImage(Attachment $attachment): self
    {
        $this->attributes['avatar_url'] = Storage::url($attachment->url);

        return $this;
    }

    // Accessors
    public function getPositionAttribute()
    {
        return $this->employee?->position;
    }

    public function getFullNameAttribute(): ?string
    {
        return $this->display_name ?? $this->real_name;
    }

    public function getAvatarUrlAttribute()
    {
        $mediaAvatar = $this->getFirstMediaUrl(MediaCollectionEnum::AVATAR->value, MediaConversionEnum::SMALL_THUMBNAIL->value);
        if ($mediaAvatar) {
            return $mediaAvatar;
        }

        // @TODO: remove this after all users tests and attachments removed
        $hasAvatar = isset($this->attributes['avatar_url']) ? is_valid_url($this->attributes['avatar_url']) : null;
        $hasEmail  = isset($this->attributes['email']) ? is_valid_email($this->attributes['email']) : null;

        if (!$hasAvatar && !$hasEmail) {
            return Vite::asset('resources/assets/img/gravatar.jpeg');
        }

        return ($hasAvatar) ? $this->attributes['avatar_url'] : Gravatar::get($this->attributes['email']);
    }

    public function getAvatarLgUrlAttribute()
    {
        $mediaAvatar = $this->getFirstMediaUrl(MediaCollectionEnum::AVATAR->value, MediaConversionEnum::MEDIUM_THUMBNAIL->value);
        if ($mediaAvatar) {
            return $mediaAvatar;
        }
        return str_replace('s=80', 's=580', $this->getAvatarUrlAttribute());
    }

    public function setOtpAttribute(int $otp): void
    {
        $this->addMeta('otp', $otp);
    }

    public function setOtpExpiresAtAttribute(Carbon $otpExpiresAt): void
    {
        $this->addMeta('otp_expires_at', $otpExpiresAt->format('Y-m-d H:i:s'));
    }

    public function setRoles(array $newRoles): self
    {
        $roles = $this->roles;
        foreach ($newRoles as $role) {
            if (!Role::where('name_en', $role)->first()) {
                throw RoleApplicationException::roleDoesNotExist();
            }
            if (!\in_array($role, $roles, true)) {
                $roles[] = $role;
            }
        }

        $this->attributes['roles'] = json_encode($roles);

        return $this;
    }

    public function getResumeUrlAttribute()
    {
        if ($this->hasRole('teacher')) {
            return site_url("teacher/{$this->user_login}");
        }
        if ($this->hasRole('mentor')) {
            return site_url("mentor/{$this->user_login}");
        }

        return site_url("cv/{$this->user_login}");
    }

    public function getOtpAttribute()
    {
        return $this->meta['otp'] ?? '';
    }

    public function getOtpExpiresAtAttribute(): Carbon
    {
        return isset($this->meta['otp_expires_at']) ? Carbon::parse($this->meta['otp_expires_at']) : now()->subSecond();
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
        $day                = Lang::toPersian($createdAtInPersian->format('%d'));
        $month              = $createdAtInPersian->format('%B');
        $year               = Lang::toPersian($createdAtInPersian->format('%Y'));

        return sprintf('%s %s %s', $day, $month, $year);
    }

    public function addMeta($key, $value): void
    {
        $meta = $this->meta ?? [];
        $meta = array_merge($meta, [
            $key => $value,
        ]);
        $this->meta = $meta;
    }

    public function unsetMeta($key): void
    {
        $meta = $this->meta;
        if (!isset($meta[$key])) {
            return;
        }
        unset($meta[$key]);
        $this->meta = $meta;
    }

    public function userSettings(): HasMany
    {
        return $this->hasMany(UserSetting::class, 'user_id');
    }

    public function storeSetting(string $key, string $value)
    {
        return UserSetting::query()
            ->updateOrCreate(
                [
                    'meta_key' => $key,
                    'user_id'  => $this->id,
                ],
                [
                    'meta_value' => $value,
                ]
            )
        ;
    }

    public function dropSetting(string $key)
    {
        return UserSetting::query()
            ->where('user_id', '=', $this->id)
            ->where('meta_key', '=', $key)
            ->delete()
        ;
    }

    public function getSetting(string $key): ?string
    {
        /** @var null|UserSetting $setting */
        $setting = $this->userSettings()
            ->where('meta_key', '=', $key)
            ->first()
        ;

        return $setting?->meta_value;
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class, 'replier_id');
    }

    protected static function newFactory()
    {
        return UserFactory::new();
    }

    //    public function getModuleName(): string
    //    {
    //        return 'user';
    //    }
}
