<?php

namespace Modules\BPM\DTOs;

use Modules\BPM\Entities\Task;

class UserInfo
{
    public int|null $userId = null;
    public string|null $email = null;
    public string|null $fullName = null;
    public string $mobile;

    public function __construct($fullName, $mobile, $email, $user_id = null)
    {
        $this->fullName = $fullName;
        $this->mobile = $mobile;
        $this->email = $email;

        if ($user_id) {
            $this->user_id = $user_id;
        } else {
            $this->user_id = self::findUserId($this->email, $this->mobile);
        }

    }


    public static function findUserId($email, $mobile)
    {
        $user_id = null;

        // find user id by email
        if (Validation::is_valid_email($email)) {
            $user = get_user_by('email', $email);
            if (isset($user->ID) && $user->ID > 0)
                $user_id = $user->ID;
        }

        // find user id by mobile
        if (is_null($user_id) && Validation::is_valid_mobile($mobile)) {
            $user = get_users(['meta_key' => 'u_mobile', 'meta_value' => $mobile])[0];
            if (isset($user->ID) && $user->ID > 0)
                $user_id = $user->ID;
        }

        return $user_id;
    }

    public static function fromUser($user_id): UserInfo
    {
        $user = AuthService::user($user_id);
        return new self($user->display_name, $user->mobile, $user->user_email, $user_id);
    }

    public static function fromTask(Task $task): UserInfo
    {
        return new self($task->full_name, $task->mobile, $task->email, $task->user_id);
    }
}
