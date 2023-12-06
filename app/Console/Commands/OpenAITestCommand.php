<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use OpenAI\Laravel\Facades\OpenAI;

class OpenAITestCommand extends Command
{
    // The name and signature of the console command
    protected $signature = 'openai:test {threadID} {prompt}';

    // The console command description
    protected $description = 'Test OpenAI responses';

    // Execute the console command
    public function handle()
    {
        $threadID = $this->argument('threadID');
        $prompt = $this->argument('prompt');

        // Assuming you have a method in your OpenAI service that handles the request
        //$response = OpenAI::completions([
        //    'model' => 'gpt-3.5-turbo-instruct', // Adjust model as necessary
        //    'prompt' => $prompt,
        //    'max_tokens' => 150, // Example value
        //]);

        $result = OpenAI::chat()->create([
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        echo $result->choices[0]->message->content; // Hello! How can I assist you today?


    }
        // Additional logic as needed...
    }
}
