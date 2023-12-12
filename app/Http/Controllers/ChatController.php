<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prompt;
use App\Models\Message;
use App\Services\OpenAIService;
use App\Events\MessageSent;



class ChatController extends Controller
{


    public function __construct()
    {
        // This will apply the auth middleware to all methods in this controller
        $this->middleware('auth');

        // If you want to apply the auth middleware only to specific methods, use:
        // $this->middleware('auth')->only(['methodName1', 'methodName2']);
        // Or, to exclude specific methods, use:
        // $this->middleware('auth')->except(['methodName1', 'methodName2']);
    }

    /**
     * Show the chat interface for a given AI bot.
     *
     * @param  string  $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        // You can add logic here to fetch details about the AI bot based on the slug
        // For example, $aiBot = AiBot::where('slug', $slug)->first();

        $AI = (new Prompt)->getBySlug($slug);

        $threadId = 'thread_64bdfc83df5c96.90250341';
        // If the AI bot is not found, you might want to redirect or show an error
         if (!$AI) {
             abort(404);
         }

        $otherChats = Message::latestThreadsByUser(auth()->id());


        // Pass the AI bot data to the view
        return view('chat.index', compact('AI','threadId', 'otherChats'));
    }

    /**
     * Show the chat interface for a given AI bot.
     *
     * @param  string  $slug
     * @return \Illuminate\View\View
     */
    public function thread($slug, $thread)
    {
        // You can add logic here to fetch details about the AI bot based on the slug
        // For example, $aiBot = AiBot::where('slug', $slug)->first();


        $AI = (new Prompt)->getBySlug($slug);

        $threadId = $thread;
        // If the AI bot is not found, you might want to redirect or show an error
         if (!$AI) {
             abort(404);
         }

        $otherChats = Message::latestThreadsByUser(auth()->id());


        // Pass the AI bot data to the view
        return view('chat.index', compact('AI','threadId', 'otherChats'));
    }

    public function fetchMessages($threadid)
    {
        $threadId = $threadid;
        $userId = auth()->id(); // Assuming you're using Laravel's authentication to get the current user's ID
        $messages = Message::forThreadAndUser($threadId, $userId)->get();

        return $messages;
    }

    public function sendMessage(Request $request, $threadid)
    {

        $user = auth()->user();

        $prompt = Message::getByThread($threadid)
                           ->with('prompt')
                           ->firstOrFail()->prompt;

        // Access posted data
        $postData = $request->all();



        //TODO VALIDATE AND SANITISE THIS MESSAGE
        $postData['message'];


        $openAIService = new OpenAIService;
        $messages = $openAIService->prepareChatMessages($threadid);


        if(!empty($messages['user'])) {
            //If we are here soemthign is bad probably fail or retry the api call??
            //WE MIGHT WANT TO STORE THIS here first before sending so we can jsut refresh a call on error

        } else {
            $messages['user'] = $postData['message'];
        }

        $item_order = Message::getMaxItemOrderForThread($threadid);
        $item_order = $item_order + 2;

        $user_message = [
            'id_message' => md5(microtime()),
            'id_thread' => $threadid,
            'id_customer' => auth()->id(),
            'id_prompt' => $prompt->id,
            'role' => 'user',
            'content' => $messages['user'],
            'item_order' => $item_order,
            'total_characters' => 0,
            'saved' => 1,
            'dall_e_array' => null
        ];

        $userMessageModel = new Message($user_message);
        $userMessageModel->save();

        $userMessageModel->load('user', 'prompt'); //need this to render names

        broadcast(new MessageSent($user, $userMessageModel));


       $result =  $openAIService->sendPrepairedMessage($prompt,$messages );



       if(!empty($result->choices[0]->message->content)) {
        // OK WE GOT A MESSAGE BACK



        $assistant_message = [
            'id_message' => md5(microtime()),
            'id_thread' => $threadid,
            'id_customer' => auth()->id(),
            'id_prompt' => $prompt->id,
            'role' => 'assistant',
            'content' => $result->choices[0]->message->content,
            'item_order' => $item_order,
            'total_characters' => 0,
            'saved' => 1,
            'dall_e_array' => null
        ];

                // Save user message



        // Save assistant message
        $assistantMessageModel = new Message($assistant_message);
        $assistantMessageModel->save();

        $assistantMessageModel->load('user', 'prompt');
        broadcast(new MessageSent($user, $assistantMessageModel));

       }

    }

}
