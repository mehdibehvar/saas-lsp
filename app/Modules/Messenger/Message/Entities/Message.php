<?php

namespace App\Modules\Messenger\Message\Entities;

use App\Core\User\Entities\User;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Report\Contracts\ReportableInterface;
use App\Modules\Messenger\Report\Traits\Reportable;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Qirolab\Laravel\Reactions\Contracts\ReactableInterface;
use Qirolab\Laravel\Reactions\Traits\Reactable;

class Message extends BaseModel implements ReactableInterface, ReportableInterface
{
    use Reactable,
        Reportable;

    protected $guarded = ['id'];
    protected $table = 'messenger_messages';

    protected $casts = [
        'meta' => 'array',
    ];

    protected $perPage = 15;

    public array $protectedFields = [
        'content',
        'caption',
        'meta',
    ];

    public static function reactionOptions(): array
    {
        return [];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'question_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(__CLASS__, 'question_id');
    }

    public function forwarded(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'forwarded_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function readBy()
    {
        return $this->conversation
            ->users()
            ->where('user_id', '!=', auth()->id())
            ->where('latest_seen_at', '>=', $this->created_at)
            ->get();
    }
}
