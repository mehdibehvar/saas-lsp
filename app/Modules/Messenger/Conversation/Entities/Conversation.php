<?php

namespace App\Modules\Messenger\Conversation\Entities;

use App\Core\User\Entities\User;
use App\Modules\Messenger\Conversation\Database\factories\ConversationFactory;
use App\Modules\Messenger\Conversation\Enums\ConversationUserStatus;
use App\Modules\Messenger\Conversation\Entities\Pivot\ConversationUserPivot;
use App\Modules\Messenger\Message\Entities\Message;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversation extends BaseModel
{
    use SoftDeletes,
        HasFactory;

    protected $guarded = ['id'];
    protected $table = 'messenger_conversations';

    protected $casts = [
        'expired_at' => 'datetime',
    ];

    public array $protectedFields = [
        'name',
        'image',
    ];

    protected static function newFactory()
    {
        return ConversationFactory::new();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'messenger_conversations_users')
            ->withPivot([
                'is_admin',
                'permissions',
                'status',
                'latest_delivery_at',
                'latest_seen_at',
            ])
            ->using(ConversationUserPivot::class)
            ->withTimestamps();
    }

    public function activeUsers(): BelongsToMany
    {
        return $this->users()->whereStatus(ConversationUserStatus::Active->value);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->latest();
    }

    public function lastMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latest();
    }

    public function unreadMessages()
    {
        $user = $this->users()
            ->where('user_id', auth()->id())
            ->first();

        if (!is_null($user)) {
            return $this->messages()
                ->whereDate('created_at', '>=', $user->pivot->latest_seen_at);
        }

        return null;
    }

    public function senderMessages(User $sender)
    {
        return $this->messages()
            ->whereNull('read_at')
            ->where('user_id', $sender->id);
    }
}
