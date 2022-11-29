<?php

namespace Modules\Support\Validators;

use App\Core\User\Facades\UserService;
use Core\Contracts\EntityValidator;
use Modules\Support\Entities\Reply;

class ReplyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'content' => 'required|min:10',
            'attachment' => 'nullable|file|max:512',
        ];
    }

    public function hasCustomError(): bool
    {
        if (! request()->routeIs('topics.replies.update')) {
            return false;
        }

        $user = UserService::user();
        $reply = Reply::query()->find(request()->route('id'));

        if (! $reply->canEditBy($user)) {
            $this->setError('اجازه ویرایش این محتوا را ندارید');

            return true;
        }

        return false;
    }

    public function messages(): array
    {
        return [
            'content.min' => 'پاسخ ارسالی باید حداقل ۱۰ حرف باشد',
        ];
    }
}
