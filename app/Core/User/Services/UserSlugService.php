<?php

namespace App\Core\User\Services;

use App\Core\User\Entities\User;

class UserSlugService
{
    public function makeSlug(User $user): string
    {
        if ($user->slug) {
            return;
        }

        if (!is_null($user->email)) {
            $slug = $this->extractFromEmail($user->email);
            return $this->ensureSlugIsUnique($slug);
        }

        $slug = $this->extractFromName($user->real_name);
        return $this->ensureSlugIsUnique($slug);
    }

    private function ensureSlugIsUnique($slug): string
    {
        do {
            $isSlugUnique = User::query()
                ->where('slug', $slug)
                ->exists();

            if (!$isSlugUnique) {
                $slug = $slug . rand(100, 1000);
                $isSlugUnique = User::query()
                    ->where('slug', $slug)
                    ->exists();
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

        return preg_replace('/[^a-zA-Z0-9]/', '', $email);
    }

    private function extractFromName(string $name): string
    {
        return $name;
    }
}
