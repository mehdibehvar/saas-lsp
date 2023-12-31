<?php

namespace App\Modules\Messenger\Message\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Messenger\Message\Entities\Message;
use App\Modules\Messenger\Message\Http\Transformers\V3\Client\MessageTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\Messenger\Conversation\Http\Transformers\V3\Client\ConversationTransformer;

class MessageTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'parent',
		'children',
		'question',
		'comments',
		'forwarded',
		'sender',
		'conversation',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'conversation_id',
		'type',
		'content',
		'reply_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'conversation_id',
		'type',
		'content',
		'reply_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'conversation_id',
		'type',
		'content',
		'reply_count',
	];*/

    public function includeParent(Message $message): Item
    {
        $parent = $message->parent;

        return $this->item($parent, new MessageTransformer($this->request), 'parent');
    }
    public function includeChildren(Message $message): Collection
    {
        $children = $message->children;

        return $this->collection($children, new MessageTransformer($this->request), 'children');
    }
    public function includeQuestion(Message $message): Item
    {
        $question = $message->question;

        return $this->item($question, new MessageTransformer($this->request), 'question');
    }
    public function includeComments(Message $message): Collection
    {
        $comments = $message->comments;

        return $this->collection($comments, new MessageTransformer($this->request), 'comments');
    }
    public function includeForwarded(Message $message): Item
    {
        $forwarded = $message->forwarded;

        return $this->item($forwarded, new MessageTransformer($this->request), 'forwarded');
    }
    public function includeSender(Message $message): Item
    {
        $sender = $message->sender;

        return $this->item($sender, new UserTransformer($this->request), 'sender');
    }
    public function includeConversation(Message $message): Item
    {
        $conversation = $message->conversation;

        return $this->item($conversation, new ConversationTransformer($this->request), 'conversation');
    }

}
