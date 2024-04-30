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

use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Repositories\NotificationRecipientRepository;
use App\Core\Notify\Services\Notification\NotificationResender;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Prettus\Repository\Exceptions\RepositoryException;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class RetryFailedNotification extends Command
{
    protected $name = 'notification:retry-failed';

    protected $description = 'Retry Failed Notification.';

    private ProgressBar $progressBar;

    public function __construct(
        private readonly NotificationResender $notificationResender,
        private readonly NotificationRecipientRepository $notifyUserRepository
    ) {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    /**
     * @throws RepositoryException
     */
    public function handle(): void
    {
        $baseQuery = $this->notifyUserRepository
            ->getRetryableFailedNotification();

        $notificationCount = $baseQuery->count();
        $this->progressBar->start($notificationCount);
        $baseQuery->chunkById(
            config('notification.chunk_size'),
            function (Collection $collection): void {
                $collection->each(function (NotificationRecipient $notificationUser): void {
                    $this->notificationResender->resend($notificationUser);
                    $this->progressBar->advance();
                });
            }
        )
        ;

        $this->progressBar->finish();
        $message = "{$notificationCount} Retry failed notification successfully done.";
        Log::info($message);
        $this->info($message);
    }
}
