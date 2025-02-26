<?php

namespace App\Core\User\Console;

use App\Core\User\Entities\User;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;

class UpdateUserPasswords extends Command
{
    protected $signature = 'users:update-passwords';
    protected $description = 'Update passwords for users without passwords based on their contact information.';
    private $progressBar;
    private $stats = [
        'mobile' => 0,
        'email' => 0,
        'national_code' => 0,
        'slug' => 0,
    ];

    public function handle()
    {
        ini_set('memory_limit', -1);
        ini_set('max_execution_time', 0);
        
        $this->progressBar = new ProgressBar($this->output, User::query()->whereNull('password')->count());

        User::query()->whereNull('password')->orderBy('id')->chunkById(100, function ($users) {
            $this->processUsers($users);
        });

        $this->reportStatistics();
        $this->info("\nبه‌روزرسانی پسوردها کامل شد.");
    }

    private function processUsers($users)
    {
        $this->progressBar->start();

        foreach ($users as $user) {
            $newPassword = $this->determinePassword($user);
            if ($newPassword) {
                $this->updateUserPassword($user, $newPassword);
            }
            $this->progressBar->advance();
        }

        $this->progressBar->finish();
    }

    private function determinePassword(User $user): ?string
    {
        if (!empty($user->mobile)) {
            $this->stats['mobile']++;
            return $user->mobile;
        } elseif (!empty($user->email)) {
            $this->stats['email']++;
            return $user->email;
        } elseif (!empty($user->national_code)) {
            $this->stats['national_code']++;
            return $user->national_code;
        } elseif (!empty($user->slug)) {
            $this->stats['slug']++;
            return $user->slug;
        }

        return null;
    }

    private function updateUserPassword(User $user, string $newPassword)
    {
        $user->password = $newPassword;
        return $user->save();
    }

    private function reportStatistics(): void
    {
        $this->info("\n\nگزارش نهایی:");
        $this->info("تعداد کاربرانی که پسوردشان با شماره موبایل به‌روزرسانی شد: {$this->stats['mobile']}");
        $this->info("تعداد کاربرانی که پسوردشان با ایمیل به‌روزرسانی شد: {$this->stats['email']}");
        $this->info("تعداد کاربرانی که پسوردشان با کد ملی به‌روزرسانی شد: {$this->stats['national_code']}");
        $this->info("تعداد کاربرانی که پسوردشان با اسلاگ به‌روزرسانی شد: {$this->stats['slug']}");
    }
}
