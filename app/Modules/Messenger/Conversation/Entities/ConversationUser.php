<?php

namespace App\Modules\Messenger\Conversation\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConversationUser extends Model
{
    use SoftDeletes,
        HasFactory;

    protected $guarded = ['id'];

    protected $table = 'messenger_conversations_users';
}
