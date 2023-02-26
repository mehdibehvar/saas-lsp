<?php

namespace App\Modules\OKB\Entities;

use App\Core\General\Services\Like\Casts\LikesLogCast;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\User\Entities\User;
use App\Modules\OKB\Database\factories\OKBReplyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int id
 * @property int $replier_id
 * @property int $okb_topic_id
 * @property string content
 * @property int $likes
 * @property LikesLogObject $likesLog
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null deleted_at
 *
 * relations
 * @property OKBTopic $topic
 * @property User $replier
 */
class OKBReply extends Model
{
    use HasAttachment, HasFactory;

    protected $table = 'okb_replies';

    protected $guarded = ['id'];

    protected $casts = [
        'likes_log' => LikesLogCast::class,
    ];

    public static function newFactory()
    {
        return OKBReplyFactory::new();
    }

    public static function new(OKBTopic $topic, User $replier, string $content, ?Attachment $attachment = null): OKBReply
    {
        $reply = new self;
        $reply->content = $content;
        $reply->topic()->associate($topic);
        $reply->replier()->associate($replier);
        $reply->save();
        if ($attachment) {
            $reply->attachments()->save($attachment);
        }

        return $reply;
    }

    public function replier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replier_id');
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(OKBTopic::class, 'okb_topic_id');
    }

    public function isOwner(User $user)
    {
        return $user->id == $this->replier_id;
    }
}
