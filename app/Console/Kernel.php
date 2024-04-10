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

namespace App\Console;

use App\Core\Comment\Commands\UpdateCommentsStarts;
use App\Core\ShortLink\Jobs\CreateShortLinkForEntities;
use App\Modules\CMS\Console\CreateHookCacheFile;
use App\Modules\HR\Shared\Console\UpdateEmployeesPermissions;
use App\Modules\LMS\Enrollment\Commands\ChaptersProgressCommand;
use App\Modules\LMS\Enrollment\Commands\MigrateChapterEnrollmentsToEnrollmentsTable;
use App\Modules\LMS\Product\Commands\GatherAllProductItemTimeDuration;
use App\Modules\Migration\DataMigrator\AttachmentDataMigrator;
use App\Modules\Migration\DataMigrator\ChapterEnrollmentDataMigrator;
use App\Modules\Migration\DataMigrator\CommentDataMigrator;
use App\Modules\Migration\DataMigrator\CouponDataMigrator;
use App\Modules\Migration\DataMigrator\CRMDataMigrator;
use App\Modules\Migration\DataMigrator\EnrollmentDataMigrator;
use App\Modules\Migration\DataMigrator\FAQDataMigrator;
use App\Modules\Migration\DataMigrator\PostsDataMigrator;
use App\Modules\Migration\DataMigrator\ProductItemCommentDataMigrator;
use App\Modules\Migration\DataMigrator\ProductsDataMigrator;
use App\Modules\Migration\DataMigrator\SumProductItemAttachmentsDataMigrator;
use App\Modules\Migration\DataMigrator\TermsDataMigrator;
use App\Modules\Migration\DataMigrator\TopicAndReplyDataMigrator;
use App\Modules\Migration\DataMigrator\UpdateEnrollmentProgressPercent;
use App\Modules\Migration\DataMigrator\UserDataMigrator;
use App\Modules\Migration\DataMigrator\UserItemsDataMigrator;
use App\Modules\Migration\DataMigrator\UserRequestDataMigrator;
use App\Modules\MigrationShahreBabak\DataMigrator\PostsDataMigrator as ShahreBabakPostDataMigrator;
use App\Modules\Support\Console\SetCommunityIdForTopicsCommand;
use App\Modules\Support\Listeners\CloseOldTopics;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Artisan;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        PostsDataMigrator::class,
        ProductsDataMigrator::class,
        TermsDataMigrator::class,
        UserDataMigrator::class,
        UserRequestDataMigrator::class,
        ChapterEnrollmentDataMigrator::class,
        CommentDataMigrator::class,
        AttachmentDataMigrator::class,
        EnrollmentDataMigrator::class,
        ProductItemCommentDataMigrator::class,
        TopicAndReplyDataMigrator::class,
        FAQDataMigrator::class,
        CRMDataMigrator::class,
        ShahreBabakPostDataMigrator::class,
        SumProductItemAttachmentsDataMigrator::class,
        UserItemsDataMigrator::class,
        CouponDataMigrator::class,
        GatherAllProductItemTimeDuration::class,
        UpdateEnrollmentProgressPercent::class,
        ChaptersProgressCommand::class,
        UpdateEmployeesPermissions::class,
        UpdateCommentsStarts::class,
        MigrateChapterEnrollmentsToEnrollmentsTable::class,
        SetCommunityIdForTopicsCommand::class,
        CreateHookCacheFile::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('telescope:prune --hours=' . config('telescope.prune_time'))->daily();

        $schedule
            ->call(static fn () => CreateShortLinkForEntities::dispatch())
            ->everyTwoMinutes()
            ->name('create-short-link-for-entities')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => CloseOldTopics::dispatch())
            ->daily()
            ->name('CloseOldTopics')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('task:register-payment-info'))
            ->daily()
            ->name('RegisterTaskPaymentInfo')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('task:dispatch-abandoned'))
            ->daily()
            ->name('AbandonedTasksDispatcher')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('task:dispatch-backlogs'))
            ->daily()
            ->name('BacklogTasksDispatcher')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('task:fetch-user-id'))
            ->daily()
            ->name('FetchTaskUserId')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('payment:register-document'))
            ->daily()
            ->name('RegisterDocumentForPayments')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('topics:set-community'))
            ->days(2)
            ->name('set community id for topics')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('notification:scan'))
            ->everyMinute()
            ->name('Scan notifications')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('notification:retry-failed'))
            ->hourly()
            ->name('Retry failed notifications')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('job-position:fetch'))
            ->daily()
            ->at('06:00')
            ->name('Job position fetch')
            ->withoutOverlapping()
        ;

        $this->runDefaultQueue($schedule);
        $this->runPrepareNotificationQueue($schedule);
        $this->runSendNotificationQueue($schedule);
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }

    private function runDefaultQueue(Schedule $schedule): void
    {
        $this->runQueue($schedule, 'default');
    }

    private function runPrepareNotificationQueue(Schedule $schedule): void
    {
        $this->runQueue($schedule, 'prepare-notification');
    }

    private function runSendNotificationQueue(Schedule $schedule): void
    {
        $this->runQueue($schedule, 'send-notification');
    }

    private function runQueue(Schedule $schedule, string $queue): void
    {
        $schedule->call(fn () => $this->queueHandler($queue))
            ->name("monitor_queue_listener_{$queue}")
            ->everyMinute()
        ;
    }

    private function queueHandler(string $queue): void
    {
        $cacheFile    = base_path('queue.pid');
        $cacheContent = $this->getCacheContent($cacheFile);

        $needToBeRunAgain = $this->checkProcessStatus($cacheContent, $queue);

        if ($needToBeRunAgain) {
            $this->runQueueListener($queue);
        }
    }

    private function getCacheContent(string $cacheFile): array
    {
        if (file_exists($cacheFile)) {
            return json_decode(file_get_contents($cacheFile), true) ?: [];
        }

        return [];
    }

    private function checkProcessStatus(array $cacheContent, string $queue): bool
    {
        if (isset($cacheContent[$queue])) {
            $processId = $cacheContent[$queue];

            return empty(exec("ps -p {$processId} --no-heading | awk '{print $1}'"));
        }

        return true;
    }

    private function runQueueListener(string $queue): void
    {
        $basePath = base_path();
        $command  = "/usr/bin/php -c {$basePath}/php.ini {$basePath}/artisan queue:listen";
        $command .= " --queue={$queue} --tries=3 > /dev/null & echo $!";
        $processId = exec($command);

        $this->updateCacheFile($queue, $processId);
    }

    private function updateCacheFile(string $queue, string $processId): void
    {
        $cacheFile            = base_path('queue.pid');
        $cacheContent         = $this->getCacheContent($cacheFile);
        $cacheContent[$queue] = $processId;
        file_put_contents($cacheFile, json_encode($cacheContent));
    }
}
