<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Illuminate\Support\Facades\DB;
use Longman\TelegramBot\Exception\TelegramException;
use Longman\TelegramBot\Request;
use Longman\TelegramBot\Telegram;


class TelegramCompareUpdates extends Command
{

    protected $signature = 'rusgpt:compare-updates
                                {--l|limit : Лимит . По умолчанию "100" максимум)}
                                {--o|offset : С какого номера сообщения получать данные. По умолчанию "1" первое в наличии)}';

    protected $description = 'Получает все доступные обновления от telegram и сравнивает с обработанными';

    /**
     * @throws TelegramException
     */
    public function handle(Telegram $bot): void
    {

        $limit = (int)$this->option('limit') ?? 100;
        $offset = (int)$this->option('offset') ?? 1;
        $this->info("Пробуем получить обновления -limit=$limit -offset=$offset ... ");



        $getUpdatesResponse = Request::getUpdates(['limit'=>$limit, 'offset'=>$offset]);
        if(!$getUpdatesResponse->isOk()){
            throw new TelegramException($getUpdatesResponse->getDescription()??'Undefined error', $getUpdatesResponse->getErrorCode());
        }
        $updatesFromTelegram = $getUpdatesResponse->getRawData();
        $missedUpdates = $this->selectMissedUpdates($updatesFromTelegram);

        foreach ($missedUpdates as $update) {
            $this->info('Update['.$update['id'].'] does not processed.');
        }

    }


    private function selectMissedUpdates($array): array
    {
        $sql = '
                SELECT *
                FROM `bot_telegram_update`
                WHERE id not in ('.implode(',',array_intersect_key($array, array_flip(['update_id']))).')
                ORDER BY `id` DESC
            ';
        return DB::select($sql);

    }
}
