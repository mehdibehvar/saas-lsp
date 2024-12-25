<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Support\Http\Controllers;

use App\Core\General\Services\Like\StoreLike;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Events\ReplyDeleted;
use App\Modules\Support\Events\ReplyDisliked;
use App\Modules\Support\Events\ReplyLiked;
use App\Modules\Support\Exceptions\ReplyVerificationException;
use App\Modules\Support\Validators\ReplyValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReplyController
{
    public function reply(Request $request, Topic $topic)
    {
        // TODO: authorize
        $replyValidator = ReplyValidator::validateOrFail($request->all());
        $replier        = Auth::user();

        //        $fileData = json_decode($replyValidator->get('attachment'), true);
        //        $attachment = Attachment::createOrUpdate($fileData, 'پاسخ به تاپیک');
        //        $reply = $topic->reply($replier, $replyValidator->get('content'), $attachment);

        DB::beginTransaction();
        try {
            $reply = $topic->reply($replier, $replyValidator->get('content'), null, $replyValidator->get('unique_id'));
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }
        return JsonResponse::success('پاسخ با موفقیت ثبت شد.', compact('reply'));
    }

    public function update(Request $request, Topic $topic, Reply $reply)
    {
        $replyValidator = ReplyValidator::validateOrFail($request->all());

        //        $fileData = json_decode($replyValidator->get('attachment'), true);
        //        $attachment = Attachment::createOrUpdate($fileData, ' فایل ضمیمه پاسخ' . $topic->title);
        //        if ($attachment) {
        //            $reply->attachments()->save($attachment);
        //        }
        $reply->content = $replyValidator->get('content');
        $reply->save();

        return JsonResponse::success('ذخیره شد. کمی صبر کنید ...');
    }

    public function delete(Topic $topic, Reply $reply)
    {
        $reply->delete();

        event(new ReplyDeleted($reply, Auth::user()));

        return JsonResponse::success('پاسخ حذف شد.');
    }

    public function like(Topic $topic, Reply $reply)
    {
        $user = Auth::user();

        if ($user->id === $reply->replier->id) {
            return JsonResponse::unprocessableEntity('شما نمی توانید پاسخ خود را لایک کنید');
        }

        $isLiked = StoreLike::store($user, $reply);
        $html    = WebResponse::view(
            'Component::like',
            [
                'entity' => $reply,
                'route'  => route('support.topic.reply.like', [
                    'reply' => $reply->id,
                    'topic' => $topic->id,
                ]),
            ]
        )->render();

        $isLiked ? event(new ReplyLiked($reply, $user)) : event(new ReplyDisliked($reply, $user));

        return JsonResponse::success('ثبت شد', [
            'html' => $html,
        ]);
    }

    public function verify(Topic $topic, Reply $reply)
    {
        try {
            $reply->verify();
        } catch (ReplyVerificationException $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success('پاسخ تایید شد.');
    }
}
