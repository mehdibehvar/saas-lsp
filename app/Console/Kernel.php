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

        if ((bool) setting('is_enabled_check_sms_code_command')) {
            $schedule->call(static fn () => Artisan::call('notification:check-sms-code'))
                ->cron('*/' . (int) setting('time_check_for_new_sms_code') . ' * * * *')
                ->name('Notification check sms code')
                ->withoutOverlapping()
            ;
        }

        $schedule->call(static fn () => Artisan::call('task:fix-call-conflict'))
            ->everyTenMinutes()
            ->name("Synchronizing the owners of a user's tasks")
            ->withoutOverlapping()
        ;

        if ((bool) setting('is_enabled_check_snappay_payments')) {
            $schedule->call(static fn () => Artisan::call('payment:check-snap-payments'))
                ->cron('*/' . (int) setting('time_check_for_snappay_payments') . ' * * * *')
                ->name('Checked SnapPay payments')
                ->withoutOverlapping()
            ;
        }

        $schedule->call(static fn () => Artisan::call('task:delayed-monitoring'))
            ->everyThirtyMinutes()
            ->name('Monitoring delayed task')
            ->withoutOverlapping()
        ;

        $schedule->call(static fn () => Artisan::call('workflow:excel_delete'))
            ->everyTwoHours()
            ->name('remove excel exported workflow task')
            ->withoutOverlapping()
        ;
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
