<?php

namespace App\Listeners;

use App\Events\TelegramMessageHandled;
use Illuminate\Support\Facades\Log;

use Longman\TelegramBot\Exception\TelegramException;
use Longman\TelegramBot\Request;
use OpenAI\Laravel\Facades\OpenAI;

class TelegramMessagesListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     * @throws TelegramException
     */
    public function handle(TelegramMessageHandled $event): void
    {
        $message = $event->message;
        $message_text = $message->getText(true);


       $result = \OpenAI\Laravel\Facades\OpenAI::chat()->create(['model' => 'gpt-3.5-turbo', 'messages' => [['role'=>'user','content'=>$message_text]], "max_tokens" => 1000]);

        Log::channel('rusgpt-msg')->info([
            'from' => $event->message->getFrom()->getUsername(),
            'msg10'=> $event->message->getText(),
            'reason' => $result->choices[0]->finishReason,
            'promptTokens' => $result->usage->promptTokens,
            'totalTokens' => $result->usage->totalTokens,
            'model' => $result->model,
        ]);


        Request::sendMessage([
            'chat_id' => $message->getChat()->getId(),
            'text' => $result->choices[0]->message->content
        ]);
    }
}
