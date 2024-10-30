<?php

declare(strict_types = 1);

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

namespace App\Core\Quiz\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Quiz\Database\Factories\AnswersheetFactory;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * @property int               $id
 * @property int               $quiz_id
 * @property int               $user_id
 * @property int               $corrected_by
 * @property int               $point
 * @property string            $note
 * @property bool              $is_time_up
 * @property AnswersheetStatus $status
 * @property Carbon            $corrected_at
 * @property Carbon            $starts_at
 * @property Carbon            $ends_at
 * @property Quiz              $quiz
 * @property User              $user
 * @property User              $corrector
 * @property Answer[]|HasMany  $answers
 */
class Answersheet extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use InteractsWithCoreMedia;
    use SoftDeletes;
    use HasAttachment;

    protected $table = 'quiz_answersheets';

    protected $guarded = ['id'];

    protected $casts = [
        'status'     => AnswersheetStatus::class,
        'is_time_up' => 'boolean',
    ];

    protected $dates = [
        'corrected_at',
        'starts_at',
        'ends_at',
    ];

    protected $appends = [
        'duration',
    ];

    public static function init(Quiz $quiz): self
    {
        return self::query()
            ->updateOrCreate([
                'quiz_id' => $quiz->id,
                'user_id' => Auth::id(),
            ], [
                'status'  => AnswersheetStatus::Inprogress,
                'ends_at' => now(),
            ])
        ;
    }

    public function setStatusAfterCorrection(): void
    {
        if ($this->quiz->is_wrapper) {
            $this->status = AnswersheetStatus::Survey;

            return;
        }
        // most reload answers
        $answers = $this->answers()->with('question')
            ->where('status', '!=', AnswerStatus::Survey->value)
            ->get()
        ;

        // If there is an answer that has not yet been corrected
        if ($answers->where('status', '=', AnswerStatus::Pending->value)->first()) {
            $this->status = AnswersheetStatus::AwaitingCorrection;

            return;
        }

        $passingPercent = $this->quiz->passing_percent;
        $sumEarnPercent = 0;

        /** @var Answer $answer */
        foreach ($answers as $answer) {
            $sumEarnPercent += $answer->getEarnPercent();
        }
        $earnPercent = $sumEarnPercent / $answers->count();

        if ($earnPercent >= $passingPercent) {
            $this->status = AnswersheetStatus::Passed;

            return;
        }

        $this->status = AnswersheetStatus::Failed;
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

    public function duration(): Attribute
    {
        return new Attribute(
            get: function () {
                if (!$this->ends_at || !$this->starts_at) {
                    return null;
                }
                $diff = Carbon::parse($this->ends_at)->diff(Carbon::parse($this->starts_at));

                $duration = $diff->i . "':" . $diff->s . '"';
                if ($diff->h) {
                    $duration = $diff->h . ':' . $duration;
                }

                return $duration;
            }
        );
    }

    public function note(): Attribute
    {
        return Attribute::make(
            get: static fn (?string $value = null) => $value ? html_anti_xss($value) : null,
        );
    }

    public function scopeGetWithRowNumber($query)
    {
        return $query->addSelect(['*', DB::raw('1+(SELECT count(*) from quiz_answersheets a WHERE a.point > quiz_answersheets.point and a.quiz_id = quiz_answersheets.quiz_id) as ranking')]);
    }

    protected static function newFactory()
    {
        return AnswersheetFactory::new();
    }
}
