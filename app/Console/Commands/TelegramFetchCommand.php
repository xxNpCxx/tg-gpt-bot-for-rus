<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Longman\TelegramBot\Entities\Update;
use Longman\TelegramBot\Exception\TelegramException;
use Longman\TelegramBot\Telegram;
use Longman\TelegramBot\TelegramLog;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Symfony\Component\Console\Command\SignalableCommandInterface;

class TelegramFetchCommand extends Command implements SignalableCommandInterface
{

    protected $signature = 'rusgpt:fetch
                            {--a|all-update-types : Explicitly allow all updates (including "chat_member")}
                            {--allowed-updates= : Define allowed updates (comma-seperated)}';

    protected $description = 'Fetches Telegram updates periodically';

    protected bool $shallExit = false;

    protected ?int $childPid = null;

    public function handle(Telegram $bot): void
    {
        $this->callSilent('telegram:delete-webhook');

        $options = [
            'timeout' => 30
        ];

        // allowed_updates
        if ($this->option('all-update-types')) {
            $options['allowed_updates'] = Update::getUpdateTypes();
        } elseif ($allowedUpdates = $this->option('allowed-updates')) {
            $options['allowed_updates'] = Str::of($allowedUpdates)->explode(',');
        }

        TelegramLog::initialize(
        // Main logger that handles all 'debug' and 'error' logs.
            new Logger('telegram_bot', [
                (new StreamHandler('/dev/stdout', Logger::DEBUG))->setFormatter(new LineFormatter(null, null, true)),
                (new StreamHandler('/dev/stderr', Logger::ERROR))->setFormatter(new LineFormatter(null, null, true)),
            ]),
            // Updates logger for raw updates.
            new Logger('telegram_bot_updates', [
                (new StreamHandler('/dev/stdout', Logger::INFO))->setFormatter(new LineFormatter('%message%' . PHP_EOL)),
            ])
        );

        /** @noinspection DuplicatedCode */
        $this->info("Start fetching updates...\n<comment>(Exit with Ctrl + C)</comment>");

        if ($this->childPid = pcntl_fork()) {
            // Parent process

            while (true) {

                if ($this->shallExit) {
                    exec('kill -9 ' . $this->childPid);
                    break;
                }

            }

        } else {
            // Child process

            while (true) {

                $response = rescue(fn() => $bot->handleGetUpdates($options));

                if ($response !== null && ! $response->isOk()) {
                    $this->error($response->getDescription());
                }

            }

        }
    }

    public function getSubscribedSignals(): array
    {
        return [SIGINT];
    }

    public function handleSignal(int $signal): void
    {
        $this->shallExit = true;
    }
}
