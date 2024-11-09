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
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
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

    protected static function newFactory()
    {
        return AnswersheetFactory::new();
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
}
