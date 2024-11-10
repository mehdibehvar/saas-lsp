<?php

namespace App\Modules\Messenger\Conversation\Entities\Pivot;

use App\Models\Contracts\BaseModelContract;
use App\Models\Traits\CustomRelations;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ConversationUserPivot extends Pivot implements BaseModelContract
{
    use CustomRelations;

    protected $table = 'messenger_conversations_users';

    protected $casts = [
        'permissions' => 'array',
        'latest_delivery_at' => 'datetime',
        'latest_seen_at' => 'datetime',
    ];
}
