<?php

namespace App\Core\Notify\Services\Notifications\Commands;

use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Services\Notifications\StatusManager;
use App\Core\Notify\Utilities\QueueNotification;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class NotificationScanner extends Command
{
    protected $signature = 'notification:scan';

    protected $description = 'Checking notifications to create a queue to send them';

    private ProgressBar $progressBar;

    public function __construct()
    {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle()
    {
        $this->info(' ');
        $statusManager = app(StatusManager::class);
        $notificationUserTable = (new NotificationUser)->getTable();
        $notificationTable = (new Notification)->getTable();

        $baseQuery = NotificationUser::query()
            ->select(["{$notificationUserTable}.*", "{$notificationTable}.max_try_count"])
            ->join(
                $notificationTable,
                "{$notificationUserTable}.notification_id",
                '=',
                "{$notificationTable}.id"
            )
            ->where("{$notificationUserTable}.status", '=', NotificationStatus::INIT)
            ->whereRaw("{$notificationTable}.max_try_count >= {$notificationUserTable}.try_count")
            ->whereNull("{$notificationUserTable}.sent_at")
            ->where(function (Builder $query) use ($notificationUserTable) {
                $query->whereNull("{$notificationUserTable}.send_at")
                    ->orWhere("{$notificationUserTable}.send_at", '<=', now());
            });

        $this->progressBar->start($baseQuery->count());
        $baseQuery->chunkById(
            config('notification.chunk_size'),
            function ($results) use ($statusManager) {
                foreach ($results as $notificationUser) {
                    QueueNotification::createAQueue($statusManager, $notificationUser);
                    $this->progressBar->advance();
                }
            }
        );
        $this->progressBar->finish();
    }
}
