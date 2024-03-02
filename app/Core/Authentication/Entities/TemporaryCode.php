<?php

namespace App\Core\Authentication\Entities;

use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\Authentication\Database\Factories\TemporaryCodeFactory;
use App\Core\Authentication\Enums\TemporaryCodeTypes;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $code
 * @property TemporaryCodeTypes $type
 * @property string $value
 *
 * @property Carbon $expires_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read ?User $user
 */
class TemporaryCode extends BaseModel
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $dates = [
        'expires_at',
    ];

    protected $casts = [
        'type' => TemporaryCodeTypes::class,
        'code' => 'string',
    ];

    public array $protectedFields = [
        'value',
    ];

    public static function newFactory(): TemporaryCodeFactory
    {
        return TemporaryCodeFactory::new();
    }

    public static function existsValidCode(string $input): bool
    {
        return self::query()
            ->where('value', '=', $input)
            ->where('type', '=', self::getType($input))
            ->where('expires_at', '>=', now())
            ->exists();
    }

    public static function new(string $input, $userId = null): self
    {
        return self::query()->updateOrCreate([
            'type' => self::getType($input),
            'value' => $input,
            'user_id' => $userId
        ], [
            'code' => rand(100000, 999999),
            'expires_at' => now()->addMinutes(2)
        ]);
    }

    public static function findCode(string $input, string $code): ?self
    {
        return self::query()
            ->where('value', '=', $input)
            ->where('type', '=', self::getType($input))
            ->where('code', '=', $code)
            ->first();
    }

    /**
     * @throws AuthExceptions
     */
    public static function verify(array $data): void
    {
        $input = $data['input'] ?? ($data['mobile'] ?? $data['email']);
        $code = self::findCode($input, $data['otp']);
        if (!$code) {
            throw AuthExceptions::otpIsIncorrect();
        }
        if ($code->expires_at->lt(now())) {
            throw AuthExceptions::otpHasExpired();
        }
        $code->expires_at = now()->subSecond();
        $code->save();
    }

    private static function getType(string $input)
    {
        return is_valid_email($input) ? TemporaryCodeTypes::Email->value : TemporaryCodeTypes::Mobile->value;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
