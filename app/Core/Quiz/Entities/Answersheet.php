<?php

namespace App\Core\Quiz\Entities;

use App\Core\Quiz\Database\Factories\AnswersheetFactory;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 *
 * @property integer $quiz_id
 * @property integer $user_id
 * @property integer $corrected_by
 * @property integer $point
 * @property string $note
 *
 * @property boolean $is_time_up
 * @property AnswersheetStatus $status
 *
 * @property Carbon $corrected_at
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 *
 * @property-read Quiz $quiz
 * @property-read User $user
 * @property-read User $corrector
 * @property-read HasMany|Answer[] $answers
 */
class Answersheet extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'quiz_answersheets';

    protected $guarded = ['id'];

    protected $casts = [
        'status' => AnswersheetStatus::class,
        'is_time_up' => 'boolean'
    ];

    protected $dates = ['corrected_at', 'starts_at', 'ends_at'];

    protected static function newFactory()
    {
        return AnswersheetFactory::new();
    }

    public static function init(Quiz $quiz): self
    {
        return Answersheet::query()
            ->updateOrCreate([
                'quiz_id' => $quiz->id,
                'user_id' => UserService::userId(),
            ], [
                'status' => AnswersheetStatus::Inprogress,
                'ends_at' => now(),
            ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function corrector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corrected_by');
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'answersheet_id');
    }
}
