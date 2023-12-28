<?php

namespace App\Core\Quiz\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Quiz\Entities\AnswerLog;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswerTransformer;

class AnswerLogTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'relatedAnswer',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'answer_id',
		'answer',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'answer_id',
		'answer',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'answer_id',
		'answer',
		'status',
	];*/

    public function includeUser(AnswerLog $answerLog): Item
    {
        $user = $answerLog->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeRelatedAnswer(AnswerLog $answerLog): Item
    {
        $relatedAnswer = $answerLog->relatedAnswer;

        return $this->item($relatedAnswer, new AnswerTransformer($this->request), 'relatedAnswer');
    }

}
