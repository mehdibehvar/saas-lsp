<?php

namespace App\Modules\Messenger\Conversation\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConversationUser extends BaseModel
{
    use SoftDeletes,
        HasFactory;

    protected $guarded = ['id'];

    protected $table = 'messenger_conversations_users';
}
