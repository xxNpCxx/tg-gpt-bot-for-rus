<?php /** @noinspection PhpMissingReturnTypeInspection */

namespace App\Providers;

use Longman\TelegramBot\Exception\TelegramException;
use Longman\TelegramBot\Request;
use Longman\TelegramBot\Telegram;
use PhpTelegramBot\Laravel\Telegram\Commands\CallbackqueryCommand;
use PhpTelegramBot\Laravel\Telegram\Commands\GenericmessageCommand;
use ReflectionException;

class TelegramServiceProvider extends \PhpTelegramBot\Laravel\TelegramServiceProvider
{

    /**
     *
     * @throws TelegramException
     * @throws ReflectionException
     */
    protected function configureTelegramBot()
    {
        $token = config('telegram.bot.api_token');

        if (! $token) {
            return;
        }

        $username = config('telegram.bot.username');

        $apiUrl = config('telegram.bot.api_url', '');
        if (! empty($apiUrl)) {
            Request::setCustomBotApiUri($apiUrl);
        }

        $bot = new Telegram($token, $username);

        // Commands Discovery
        $this->discoverTelegramCommands($bot);
        $bot->addCommandClass(CallbackqueryCommand::class);
        $bot->addCommandClass(GenericmessageCommand::class);

        // Set MySQL Connection
        $connection = app('db')->connection('mysql');
        $bot->enableExternalMySql($connection->getPdo(), 'bot_');

        // Register admins
        $this->registerTelegramAdmins($bot);

        //Limitter
        $limitterEnabled = config('telegram.bot.sequrity.limitter',true);
        if($limitterEnabled){
            $limitRateInSeconds = config('telegram.bot.sequrity.limit_rate',1);
            $bot->enableLimiter(['interval'=>$limitRateInSeconds]);
        }

        $this->app->instance(Telegram::class, $bot);
    }

}
