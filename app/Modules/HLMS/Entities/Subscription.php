<?php

namespace App\Modules\HLMS\Entities;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Database\Factories\SubscriptionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $created_by
 * @property integer $user_id
 * @property integer $course_id
 * @property integer $pay_amount
 * @property array $payload
 * @property boolean $is_active
 *
 * @property \Illuminate\Support\Carbon $expires_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Course $course
 * @property-read User $user
 * @property-read User $creator
 */
class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hlms_subscriptions';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'payload' => 'array',
    ];

    protected $dates = ['expires_at'];

    protected static function newFactory()
    {
        return SubscriptionFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
