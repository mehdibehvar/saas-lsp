<?php

namespace App\Modules\Messenger\Message\Entities;

use App\Core\User\Entities\User;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Report\Contracts\ReportableInterface;
use App\Modules\Messenger\Report\Traits\Reportable;
use Illuminate\Database\Eloquent\Model;
use Qirolab\Laravel\Reactions\Contracts\ReactableInterface;
use Qirolab\Laravel\Reactions\Traits\Reactable;

class Message extends Model implements ReactableInterface, ReportableInterface
{
    use Reactable,
        Reportable;

    protected $guarded = ['id'];
    protected $table = 'messenger_messages';

    protected $casts = [
        'meta' => 'array',
    ];

    protected $perPage = 15;

    public static function reactionOptions(): array
    {
        return [];
    }

    public function parent()
    {
        return $this->belongsTo(__CLASS__, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(__CLASS__, 'parent_id');
    }

    public function question()
    {
        return $this->belongsTo(__CLASS__, 'question_id');
    }

    public function comments()
    {
        return $this->hasMany(__CLASS__, 'question_id');
    }

    public function forwarded()
    {
        return $this->belongsTo(__CLASS__, 'forwarded_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function conversation()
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
