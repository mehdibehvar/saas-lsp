<?php

namespace App\Modules\HLMS\Entities;

use App\Modules\HLMS\Database\Factories\UserSectionFactory;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $user_id
 * @property integer $subscription_id
 * @property integer $module_id
 * @property integer $lesson_id
 * @property integer $section_id
 * @property integer $course_id
 * @property array $payload
 * @property string $ip
 *
 * @property \Illuminate\Support\Carbon $completed_at
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Carbon $visited_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Course $course
 * @property-read User $user
 * @property-read Subscription $subscription
 * @property-read Module $module
 * @property-read Lesson $lesson
 * @property-read Section $section
 */
class UserSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hlms_user_sections';

    protected $guarded = ['id'];

    protected $casts = ['payload' => 'array'];

    protected $dates = ['completed_at', 'visited_at', 'updated_at'];

    public $timestamps = false;

    protected static function newFactory()
    {
        return UserSectionFactory::new();
    }

    public static function visited(Course $course, Section $section, Subscription $subscription, $userIp)
    {
        UserSection::query()
            ->updateOrCreate([
                'user_id' => $subscription->user_id,
                'subscription_id' => $subscription->id,
                'lesson_id' => $section->lesson->id,
                'module_id' => $section->lesson->module->id,
                'section_id' => $section->id,
                'course_id' => $course->id,
            ], [
                'ip' => $userIp,
                'visited_at' => now(),
            ]);
    }

    public static function completed(Course $course, Section $section, Subscription $subscription, $userIp)
    {
        UserSection::query()
            ->updateOrCreate([
                'user_id' => $subscription->user_id,
                'subscription_id' => $subscription->id,
                'lesson_id' => $section->lesson->id,
                'module_id' => $section->lesson->module->id,
                'section_id' => $section->id,
                'course_id' => $course->id,
            ], [
                'ip' => $userIp,
                'completed_at' => now(),
            ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'section_id');
    }
}
