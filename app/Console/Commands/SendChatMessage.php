<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Events\MessageSent;
use App\Models\User;
use App\Models\Message;

class SendChatMessage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'chat:send {userId} {message}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a chat message to a user';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $userId = $this->argument('userId');
        $threadid = $this->argument('message');

        $user = User::findOrFail($userId);
        $message = (new Message)->where('id_customer', $user->id)->where('id_thread', $threadid)->where('role', 'assistant')->with(['user', 'prompt'])->first(); // Assuming you have a Message model

        event(new MessageSent($user, $message));

        $this->info("Message sent to user ID {$userId}");

        return 0;
    }
}
