<?php

namespace App\Console;

use App\Core\Comment\Commands\UpdateCommentsStarts;
use App\Core\ShortLink\Jobs\CreateShortLinkForCmsPosts;
use App\Core\ShortLink\Jobs\CreateShortLinkForHlmsCourses;
use App\Core\ShortLink\Jobs\CreateShortLinkForLmsProducts;
use App\Core\ShortLink\Jobs\CreateShortLinkForSupportTopics;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Modules\HR\Shared\Console\UpdateEmployeesPermissions;
use App\Modules\LMS\Enrollment\Commands\ChaptersProgressCommand;
use App\Modules\LMS\Enrollment\Commands\MigrateChapterEnrollmentsToEnrollmentsTable;
use App\Modules\LMS\Faculty\Console\UpdateFacultyMembersUsername;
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
use App\Modules\Support\Listeners\CloseOldTopics;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Arr;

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
        UpdateFacultyMembersUsername::class,
        MigrateChapterEnrollmentsToEnrollmentsTable::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('telescope:prune --hours=' . config('telescope.prune_time'))->daily();
        $schedule
            ->call(function () {
                // We can shorten only sixty link per minute with Zaya,
                // so we cannot run all the jobs separately.
                $map = [
                    CreateShortLinkForCmsPosts::class,
                    CreateShortLinkForHlmsCourses::class,
                    CreateShortLinkForLmsProducts::class,
                    CreateShortLinkForSupportTopics::class,
                ];
                $class = Arr::random($map);
                $class::dispatch(resolve(LinkShortener::class));
            })
            ->everyTwoMinutes()
            ->name('create-short-link-for-entities')
            ->withoutOverlapping();
        $schedule->call(fn() => CloseOldTopics::dispatch())
            ->daily()
            ->name('CloseOldTopics')
            ->withoutOverlapping();

        $path = base_path();
        $schedule->call(function () use ($path) {
            if (file_exists($path . '/queue.pid')) {
                $pid = file_get_contents($path . '/queue.pid');
                $result = exec("ps -p $pid --no-heading | awk '{print $1}'");
                $run = $result == '';
            } else {
                $run = true;
            }
            if ($run) {
                $command = '/usr/bin/php -c ' . $path . '/php.ini ' . $path . '/artisan queue:listen --tries=3 > /dev/null & echo $!';
                $number = exec($command);
                file_put_contents($path . '/queue.pid', $number);
            }
        })
            ->name('monitor_queue_listener')
            ->everyFiveMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
