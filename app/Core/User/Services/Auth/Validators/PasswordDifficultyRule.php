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

namespace App\Core\User\Services\Auth\Validators;

use App\Core\User\Services\Auth\AuthUtilities;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\InvokableRule;

class PasswordDifficultyRule implements DataAwareRule, InvokableRule
{
    /**
     * All of the data under validation.
     *
     * @var array
     */
    protected $data = [];

    /**
     * Run the validation rule.
     *
     * @param string   $attribute
     * @param mixed    $value
     * @param \Closure $fail
     */
    public function __invoke($attribute, $value, $fail): void
    {
        if (!$this->needDificulty()) {
            return;
        }

        $check = preg_match('/'.$this->getRegex().'/', $value) > 0;

        if (!$check) {
            $fail($this->passwordFailMessage());
        }
    }

    /**
     * Set the data under validation.
     *
     * @param array $data
     *
     * @return $this
     */
    public function setData($data)
    {
        $this->data = $data;

        return $this;
    }

    private function needDificulty(): bool
    {
        return
            (
                !isset($this->data['auth_type'])
                && 'password' !== AuthUtilities::keyType($this->data['unique_key'])
            )
            || 'password' !== $this->data['auth_type'];
    }

    private function getRegex()
    {
        // TODO: change setting and get only difficulty count
        return setting('password_difficulty', '^.{8,}');
    }

    private function passwordFailMessage(): string
    {
        $passwordRegex = $this->getRegex();

        return match ($passwordRegex) {
            '^.{6,}'                                     => 'پسورد حداقل باید حاوی ۶ حرف باشد.',
            '^.{8,}'                                     => 'پسورد حداقل باید حاوی ۸ حرف باشد.',
            '^(?=.*[a-z|A-Z])(?=.*[0-9]).{8,}'           => 'پسورد باید حاوی حروف و اعداد و حداقل ۸ حرف داشته باشد.',
            '^(?=.*[a-z|A-Z])(?=.*[0-9])(?=.*[\W]).{8,}' => 'پسورد باید حاوی حروف و اعداد و کاراکترهای خاص و حداقل ۸ حرف داشته باشد.',
            default                                      => 'پسورد وارد شده ضعیف می باشد.'
        };
    }
}
