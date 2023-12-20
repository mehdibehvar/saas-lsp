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

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\CommandsResponder;

use App\Core\Notify\Exceptions\CommandNotFoundException;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\CommandsResponder\Commands\StartCommand;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts\TelegramResponderAbstract;

class CommandResponderFactory
{
    private static array $commands = [
        CommandLists::START_COMMAND => StartCommand::class,
    ];

    /**
     * @throws CommandNotFoundException|\Throwable
     */
    public static function factory(string $command): TelegramResponderAbstract
    {
        if (!\array_key_exists($command, static::$commands)) {
            throw new CommandNotFoundException();
        }

        return app(static::$commands[$command]);
    }
}
