<?php

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\CommandsResponder;

use App\Core\Notify\Exceptions\CommandNotFoundException;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\CommandsResponder\Commands\StartCommand;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts\TelegramResponderAbstract;
use Throwable;

class CommandResponderFactory
{
    private static array $commands = [
        CommandLists::START_COMMAND => StartCommand::class
    ];

    /**
     * @throws CommandNotFoundException|Throwable
     */
    public static function factory(string $command): TelegramResponderAbstract
    {
        if (!array_key_exists($command, static::$commands)) {
            throw new CommandNotFoundException();
        }

        return app(static::$commands[$command]);
    }
}
