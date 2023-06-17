<?php


namespace App\Telegram\Commands;


use Longman\TelegramBot\Commands\UserCommand;
use Longman\TelegramBot\Entities\ServerResponse;

class StartCommand extends UserCommand
{

    /** @var string Command name */
    protected $name = 'start';
    /** @var string Command description */
    protected $description = 'Start';
    /** @var string Usage description */
    protected $usage = '/start';
    /** @var string Version */
    protected $version = '1.0.0';

    public function execute(): ServerResponse
    {
        info('StartCommand');
        return $this->replyToChat('Это бот GPT-3.5-turbo . Просто напиши какой-нибудь вопрос, или попроси рассказать историю о чем-то в стиле хоррора, или скинь ошибку он поможет ее решить. Попроси придумать клевый рецепт из курицы и авокадо. Бот отвечает до 1 минуты, но обычно до 15 секунд. Умеет работать с текстами не более 1000 символов. Не пытайтесь писать в несколько сообщений один вопрос. Приятного пользования! Для связи со мной: xxNpCxx@gmail.com '. $this->getMessage()->getText());
    }

}
