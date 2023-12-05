<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prompt;
use App\Models\Message;

class ChatController extends Controller
{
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

    public function fetchMessages($threadid)
    {
        $threadId = $threadid;
        $userId = auth()->id(); // Assuming you're using Laravel's authentication to get the current user's ID
        $userId = 1; // Assuming you're using Laravel's authentication to get the current user's ID
        $messages = Message::forThreadAndUser($threadId, $userId)->get();
        return $messages;
    }

    public function sendMessage(Request $request)
    {
        var_dump($request->all());
        die();
        return ['status' => 'Message Sent!'];
    }

}
