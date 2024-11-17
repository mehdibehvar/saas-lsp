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

namespace App\Core\User\Services;

use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use Illuminate\Support\Str;

class UserSlugService
{
    private int $defaultNumberFrom = 100;

    private int $defaultNumberTo = 1000;

    public function make(User $user): string
    {
        if (!empty($user->email) && !empty(trim($user->email))) {
            $slug = $this->extractFromEmail($user->email);

            return $this->ensureSlugIsUnique($slug);
        }

        if (!empty($user->display_name) && !empty(trim($user->display_name))) {
            $slug = $this->extractFromName($user->display_name);

            return $this->ensureSlugIsUnique($slug);
        }

        if (!empty($user->real_name) && !empty(trim($user->real_name))) {
            $slug = $this->extractFromName($user->real_name);

            return $this->ensureSlugIsUnique($slug);
        }

        $slug = $this->makeRandomSlug($user);

        return $this->ensureSlugIsUnique($slug);
    }

    private function ensureSlugIsUnique($slug): string
    {
        do {
            $isSlugUnique = User::query()
                ->where('slug', $slug)
                ->exists()
            ;

            if ($isSlugUnique) {
                $slug         = \sprintf('%s%s', $slug, $this->generateRandomNumber());
                $isSlugUnique = User::query()
                    ->where('slug', $slug)
                    ->exists()
                ;
            }
        } while ($isSlugUnique);

        return $slug;
    }

    private function extractFromEmail(string $email): string
    {
        if (str_contains($email, '+')) {
            $email = substr($email, 0, strpos($email, '+'));
        } elseif (str_contains($email, '@')) {
            $email = substr($email, 0, strpos($email, '@'));
        }

        return preg_replace('/[^a-zA-Z0-9]/', '', strtolower($email));
    }

    private function extractFromName(string $name): string
    {
        return \sprintf(
            '%s%s',
            preg_replace('/\s+/', '', Str::slug($name, '-')),
            $this->generateRandomNumber()
        );
    }

    private function makeRandomSlug(User $user): string
    {
        return \sprintf(
            '%s%s%s',
            strtolower(StringUtility::randomString()),
            ($user->mobile ? substr($user->mobile, -4) : ''),
            $this->generateRandomNumber()
        );
    }

    private function generateRandomNumber(): int
    {
        return random_int($this->defaultNumberFrom, $this->defaultNumberTo);
    }
}
