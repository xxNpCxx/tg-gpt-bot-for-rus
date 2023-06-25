<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Illuminate\Support\Facades\DB;
use Longman\TelegramBot\Exception\TelegramException;
use Longman\TelegramBot\Request;
use Longman\TelegramBot\Telegram;
use Symfony\Component\Console\Input\InputArgument;

/**
 * Имеет смысл только при выключенном rusgpt:fetch
 */
class TelegramCompareUpdates extends Command
{

    protected $signature = 'rusgpt:compare-updates';

    protected $description = 'Получает все доступные обновления от telegram и сравнивает с обработанными';

    /**
     * @throws TelegramException
     */
    public function handle(): void
    {

        $limit = (int)$this->argument('limit');
        $offset = (int)$this->argument('offset');
        $this->info("Пробуем получить обновления -limit=$limit -offset=$offset ... ");



        $getUpdatesResponse = Request::getUpdates(['limit'=>$limit, 'offset'=>$offset]);
        if(!$getUpdatesResponse->isOk()){
            throw new TelegramException($getUpdatesResponse->getDescription()??'Undefined error', $getUpdatesResponse->getErrorCode());
        }
        $updatesFromTelegram = $getUpdatesResponse->getRawData();
        $this->info(print_r($updatesFromTelegram,true));
        $updatesFromRugpt = \Longman\TelegramBot\DB::selectTelegramUpdate();

        $tgIds = array_column($updatesFromTelegram,'update_id');
        $rugptIds = array_column($updatesFromRugpt,'id');
        $diff = array_diff($tgIds,$rugptIds);
        foreach ($diff as $k=>$v) {
            $this->info('Update['.$v['id'].'] does not processed.');
        }

        $this->info('Полный список полученных id с telegram:');
        $this->info(implode(' ; ',$tgIds));
        $this->info('Полный список полученных id с rusgpt:');
        $this->info(implode(' ; ',$rugptIds));

    }

    /**
     * Configure the console command.
     *
     * @return void
     */
    protected function configure()
    {
        $this
            ->addArgument('limit', InputArgument::OPTIONAL,' Лимит ."100" максимум)',100)
            ->addArgument('offset', InputArgument::OPTIONAL,'Старт с какого обновления ( 1 первый )',1)
        ;
    }

}
