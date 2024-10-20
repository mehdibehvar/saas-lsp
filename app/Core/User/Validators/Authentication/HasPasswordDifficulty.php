<?php

namespace App\Core\User\Validators\Authentication;

trait HasPasswordDifficulty
{
    public function getRegex()
    {
        return setting('password_difficulty', '^.{8,}');
    }

    public function passwordFailMessage(): string
    {
        $passwordRegex = $this->getRegex();
        $message = 'پسورد وارد شده ضعیف می باشد.';
        switch ($passwordRegex) {
            case '^.{6,}':
                $message = 'پسورد حداقل باید حاوی ۶ حرف باشد.';
                break;
            case '^.{8,}':
                $message = 'پسورد حداقل باید حاوی ۸ حرف باشد.';
                break;
            case '^(?=.*[a-z|A-Z])(?=.*[0-9]).{8,}':
                $message = 'پسورد باید حاوی حروف و اعداد و حداقل ۸ حرف داشته باشد.';
                break;
            case '^(?=.*[a-z|A-Z])(?=.*[0-9])(?=.*[\W]).{8,}':
                $message = 'پسورد باید حاوی حروف و اعداد و کاراکترهای خاص و حداقل ۸ حرف داشته باشد.';
                break;
        }

        return $message;
    }
}
