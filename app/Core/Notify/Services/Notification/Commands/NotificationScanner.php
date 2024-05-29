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

namespace App\Core\Notify\Services\Notification\Commands;

use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Services\Notification\StatusUpdater;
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

    public function handle(): void
    {
        $this->info(' ');
        $statusUpdater   = app(StatusUpdater::class);
        $notifyUserTable = (new NotificationRecipient())->getTable();
        $notifyTable     = (new Notification())->getTable();

        $baseQuery = NotificationRecipient::query()
            ->select(["{$notifyUserTable}.*", "{$notifyTable}.max_try_count", "{$notifyTable}.last_try_time"])
            ->join(
                $notifyTable,
                "{$notifyUserTable}.notification_id",
                '=',
                "{$notifyTable}.id"
            )
            ->where("{$notifyUserTable}.status", '=', NotificationStatus::INIT)
            ->where("{$notifyTable}.last_try_time", '>=', now())
            ->whereRaw("{$notifyTable}.max_try_count >= {$notifyUserTable}.try_count")
            ->whereNull("{$notifyUserTable}.sent_at")
            ->where(static function (Builder $query) use ($notifyUserTable): void {
                $query->whereNull("{$notifyUserTable}.send_at")
                    ->orWhere("{$notifyUserTable}.send_at", '<=', now())
                ;
            })
        ;

        $this->progressBar->start($baseQuery->count());
        $baseQuery->chunkById(
            config('notification.chunk_size'),
            function ($results) use ($statusUpdater): void {
                foreach ($results as $notificationUser) {
                    QueueNotification::createAQueue($statusUpdater, $notificationUser);
                    $this->progressBar->advance();
                }
            }
        );
        $this->progressBar->finish();
    }
}
