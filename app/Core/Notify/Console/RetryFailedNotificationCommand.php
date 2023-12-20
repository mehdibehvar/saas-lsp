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

namespace App\Core\Notify\Console;

use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Repositories\NotificationUserRepository;
use App\Core\Notify\Services\NotificationsUserService\NotificationUserService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Prettus\Repository\Exceptions\RepositoryException;

class RetryFailedNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'notification:retry-failed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Retry Failed Notification.';

    /**
     * Create a new command instance.
     */
    public function __construct(
        private readonly NotificationUserService $notifUserService,
        private readonly NotificationUserRepository $notifUserRepository
    ) {
        parent::__construct();
    }

    /**
     * @throws RepositoryException
     */
    public function handle(): void
    {
        $this->notifUserRepository
            ->getRetryableFailedNotification()
            ->chunkById(
                config('Notification.chunk_size'),
                function (Collection $collection): void {
                    $collection->each(function (NotificationUser $notificationUser): void {
                        $this->notifUserService->retrySendNotification($notificationUser);
                    });
                }
            )
        ;

        $message = $this->notifUserRepository->getRetryableFailedNotification()->count() . ' Retry failed notification successfully done.';
        Log::info($message);
        $this->info($message);
    }
}
