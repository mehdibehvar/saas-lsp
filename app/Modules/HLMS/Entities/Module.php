<?php

namespace App\Modules\HLMS\Entities;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Database\Factories\ModuleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $created_by
 * @property integer $course_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $description
 * @property integer $order
 * @property boolean $is_active
 * @property array $payload
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Course $course
 * @property-read \Illuminate\Database\Eloquent\Collection $lessons
 * @property-read User $creator
 */
class Module extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hlms_modules';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'payload' => 'array',
    ];

    public static function getNextOrder($course_id): int
    {
        /* @var self $lastItem */
        $lastItem = self::query()
            ->where('course_id', '=', $course_id)
            ->orderByDesc('order')
            ->select('order')->first();

        return ($lastItem->order ?? 0) + 1;
    }

    protected static function newFactory()
    {
        return ModuleFactory::new();
    }

    public function isCompleted($logs): bool
    {
        foreach ($this->lessons as $lesson) {
            if (!$lesson->isCompleted($logs)) {
                return false;
            }
        }

        return true;
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'module_id')
            ->orderBy('order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
