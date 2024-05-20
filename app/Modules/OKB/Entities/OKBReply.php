<?php

namespace App\Modules\OKB\Entities;

use App\Core\General\Services\Like\ValueObjects\LikesLogObject;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Services\Like\Casts\LikesLogCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\OKB\Database\factories\OKBReplyFactory;
use Illuminate\Support\Carbon;

/**
 * @property int id
 * @property int $replier_id
 * @property int $okb_topic_id
 * @property string content
 * @property int $likes
 * @property LikesLogObject $likesLog
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null deleted_at
 *
 * relations
 * @property OKBTopic $topic
 * @property User $replier
 */
class OKBReply extends BaseModel implements HasCoreMedia
{
    use InteractsWithCoreMedia, HasFactory;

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

    public function isCreatedBy(User $user):bool
    {
        return $user->id == $this->replier_id;
    }

    public function getModuleName(): string
    {
        return 'okb';
    }
}
