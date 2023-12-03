<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prompt;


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


        // If the AI bot is not found, you might want to redirect or show an error
         if (!$AI) {
             abort(404);
         }

        // Pass the AI bot data to the view
        return view('chat.show', compact('AI'));
    }
}
