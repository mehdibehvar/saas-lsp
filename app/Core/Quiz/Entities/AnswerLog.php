<?php

namespace App\Core\Quiz\Entities;

use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Carbon\Carbon;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * @property-read integer $id
 * @property integer $answer_id
 * @property integer $user_id
 * @property integer $point
 *
 * @property array $answer
 * @property array $corrected_answer
 * @property AnswerStatus $status
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Answer $relatedAnswer
 */
class AnswerLog extends BaseModel
{
    protected $table = 'quiz_answer_change_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'answer' => 'array',
        'corrected_answer' => 'array',
        'status' => AnswerStatus::class,
    ];

    public static function log(Answer $answer)
    {
        $answerLog = new self;
        $answerLog->answer_id = $answer->getKey();
        $answerLog->user_id = UserService::userId() ?? $answer->user_id;
        $answerLog->point = $answer->point;
        $answerLog->answer = $answer->answer;
        $answerLog->corrected_answer = $answer->corrected_answer;
        $answerLog->status = $answer->status;
        $answerLog->save();
    }

    public function normalizeAnswer()
    {
        $answer = $this->answer;
        if (is_array($answer)) {
            return implode(', ', $answer);
        }

        return $answer;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function relatedAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'answer_id');
    }

    public function answer(): Attribute
    {
        return Attribute::make(
            get: function (string|null $value = null) {
                if (! $value) {
                    return [];
                }
                $answer = [];
                foreach (json_decode($value, true) as $item) {
                    $answer[] = html_anti_xss($item);
                }
                return $answer;
            },
        );
    }

    public function correctedAnswer(): Attribute
    {
        return Attribute::make(
            get: function (string|null $value = null) {
                if (! $value) {
                    return [];
                }
                $answer = [];
                foreach (json_decode($value, true) as $item) {
                    $answer[] = html_anti_xss($item);
                }
                return $answer;
            },
        );
    }
}
