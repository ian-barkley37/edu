<?php
namespace App\Jobs;

use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Bus\Queueable;
use App\Services\OpenAIService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;


class AiChatMessageRequest implements ShouldQueue
{
    public $tries = 3; // Number of retries

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $prompt;
    protected $messages;
    protected $threadid;
    protected $item_order;
    protected $user;

    public function __construct($prompt, $messages, $threadid, $item_order, User $user)
    {
        $this->prompt = $prompt;
        $this->messages = $messages;
        $this->threadid = $threadid;
        $this->item_order = $item_order;
        $this->user = $user;
    }

    public function handle()
    {
        $openAIService = new OpenAIService;
        // Assuming $openAIService is injected or made available
        $result = $openAIService->sendPrepairedMessage($this->prompt, $this->messages);

        if (!empty($result->choices[0]->message->content)) {
            $assistant_message = [
                'id_message' => md5(microtime()),
                'id_thread' => $this->threadid,
                'id_customer' => $this->user->id,
                'id_prompt' => $this->prompt->id,
                'role' => 'assistant',
                'content' => $result->choices[0]->message->content,
                'item_order' => $this->item_order,
                'total_characters' => 0,
                'saved' => 1,
                'dall_e_array' => null
            ];

            $assistantMessageModel = new Message($assistant_message);
            $assistantMessageModel->save();

            $assistantMessageModel->load('user', 'prompt');
            broadcast(new MessageSent($this->user, $assistantMessageModel));
        }
    }
}
