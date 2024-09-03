<?php

namespace App\Modules\Messenger\Conversation\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\Messenger\Message\Http\Transformers\V3\Client\MessageTransformer;

class ConversationTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'users',
		'activeUsers',
		'creator',
		'messages',
		'lastMessage',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'name',
		'type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'name',
		'type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'name',
		'type',
	];*/

    public function includeUsers(Conversation $conversation): Collection
    {
        $users = $conversation->users;

        return $this->collection($users, new SafeUserTransformer($this->request), 'users');
    }

    public function includeActiveUsers(Conversation $conversation): Collection
    {
        $activeUsers = $conversation->activeUsers;

        return $this->collection($activeUsers, new SafeUserTransformer($this->request), 'activeUsers');
    }

    public function includeCreator(Conversation $conversation): Item
    {
        $creator = $conversation->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeMessages(Conversation $conversation): Collection
    {
        $messages = $conversation->messages;

        return $this->collection($messages, new MessageTransformer($this->request), 'messages');
    }

    public function includeLastMessage(Conversation $conversation): Item
    {
        $lastMessage = $conversation->lastMessage;

        return $this->item($lastMessage, new MessageTransformer($this->request), 'lastMessage');
    }

}
