<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use OpenAI\Laravel\Facades\OpenAI;
use App\Models\Prompt;
use App\Models\Message;
use App\Services\OpenAIService;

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


        $prompt = Message::getByThread($threadID)
        ->with('prompt')
        ->firstOrFail()->prompt;


        $openAIService = (new OpenAIService);

        $messages = $openAIService->prepareChatMessages($threadID);


        $messages['user'] = 'THis is the test message';


       $result =  $openAIService->sendPrepairedMessage($prompt,$messages );



       var_dump($result);
       var_dump($result->choices);
       var_dump($result->choices[0]->message->content);  die;









        $result = OpenAI::chat()->create([
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        echo $result->choices[0]->message->content; // Hello! How can I assist you today?


    //}
        // Additional logic as needed...
    }
}
