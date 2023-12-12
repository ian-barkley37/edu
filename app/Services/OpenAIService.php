<?php

namespace App\Services;

use App\Contracts\ChatServiceInterface;
use OpenAI\Laravel\Facades\OpenAI;
use App\Models\Message;
use App\Models\Prompt;

class OpenAIService implements ChatServiceInterface
{


    public function createAssistantForPrompt($prompt) {

        $response = OpenAI::assistants()->create([
            'instructions' => $$prompt->description, // Assuming 'description' holds instructions
            'name' => $$prompt->name,
            'tools' => [
                [
                    'type' => 'code_interpreter', // Adjust as needed

                ],
            ],
            'model' => $prompt->API_MODEL, // Assuming 'API_MODEL' holds the model name
        ]);



        return $response;
    }

    public function sendMessage($aiId, $userPrompt, $threadid = null)
    {
        // Retrieve AI details - assuming you have a Prompt model
        $aiDetails = Prompt::find($aiId);

        // Prepare chat messages and other parameters
        $chatMessages = $this->prepareChatMessages($aiDetails, $userPrompt);

        // Call OpenAI API
        $response = OpenAI::completions([
            'model' => $aiDetails->API_MODEL,
            'prompt' => $chatMessages,
            'max_tokens' => 150, // Example value, adjust as needed
            // Other parameters...
        ]);

        return $response;
    }


    public function sendPrepairedMessage(Prompt $prompt, $chatMessages)
    {


        //model endpoint compatibility
        // Call OpenAI API
        // VERY IMPORTANT https://platform.openai.com/docs/models/model-endpoint-compatibility

        //WE PROBABLT NEED A SMARTER WAY TO HANDLE THE MODELS

        // lets put them in the way that open AI likes
        $chatMessages =  array_map(function($key, $value) {
            return ['role' => $key, 'content' => $value];
        }, array_keys($chatMessages), $chatMessages);


        $response = OpenAI::chat()->create([
            'model' => 'gpt-3.5-turbo-16k',
            'messages' => $chatMessages,
            'max_tokens' => 150, // Example value, adjust as needed
            // Other parameters...
        ]);

        return $response;
    }

    public function prepareChatMessages($threadId)
    {
        $messages = Message::getLatestMessagesByRole($threadId);

        // Temporary storage to hold message details for comparison
        $messageDetails = $messages->reduce(function ($carry, $message) {
            $carry[$message->role] = [
                'content' => $message->content,
                'created_at' => $message->created_at
            ];
            return $carry;
        }, [
            'system' => ['content' => '', 'created_at' => null],
            'assistant' => ['content' => '', 'created_at' => null],
            'user' => ['content' => '', 'created_at' => null]
        ]);

        // Check if the last message was from the assistant
        $assistantLast = $messageDetails['assistant']['created_at'] > $messageDetails['user']['created_at'];

        if ($assistantLast) {
            // Handle the scenario where the assistant was the last to respond
            return ['wait_for_user' => true];
        }

        // Prepare the final formatted messages without 'created_at'
        $formatted = [
            'system' => $messageDetails['system']['content'],
            'assistant' => $messageDetails['assistant']['content'],
            'user' => $messageDetails['user']['content']
        ];

        return $formatted;
    }




    private function check_credits($isLogged, $userCredits, $config) {
        global $prompts;
        $checkEmbed = $prompts->get($_POST['ai_id']);

        if(!$isLogged){
            if (isset($_SESSION['message_count']) && $_SESSION['message_count'] > $config->free_number_chats) {
                if(!$checkEmbed->allow_embed_chat){
                    if(!$config->free_mode){
                        echo 'data: {"error": "[CHAT_LIMIT]"}' . PHP_EOL;
                        die();
                    }
                }
            }
        } else {
            //credits are over
            if($userCredits <= 0){
                if(!$checkEmbed->allow_embed_chat){
                    if(!$config->free_mode){
                        echo 'data: {"error": "[NO_CREDIT]"}' . PHP_EOL;
                        die();
                    }
                }
            }
        }
    }

    private function remove_duplicate_messages($messages) {
        $temp_array = array();
        $unique_messages = array();

        foreach ($messages as $key => $message) {
            $role = $message['role'];
            $content = $message['content'];

            $keyString = $role . $content;

            if (!isset($temp_array[$keyString])) {
                $temp_array[$keyString] = true;
                $unique_messages[] = $message;
            }
        }

        return $unique_messages;
    }

    private function limit_message_length($message, $max_length) {
        if (mb_strlen($message, 'UTF-8') > $max_length) {
            $message = mb_substr($message, 0, $max_length, 'UTF-8');
        }
        return $message;
    }
}
