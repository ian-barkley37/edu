<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu; // Assuming you have a Menu model
use App\Models\Prompt; // Assuming you have a Prompt model for AI prompts
use App\Models\Category; // Assuming you have a Category model for AI categories
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $config = app('config');
        // Get AI prompts
        $getPrompts = Prompt::orderBy('order', 'asc')->take($config->display_home_ai_number)->get();

        // Get categories
        $getCategories = Category::orderBy('name', 'asc')->get();

        // Get AI card styles (assuming you have a theme_skin with styles for cards)
        $theme_skin = [
            'ai_card_style' => 'some-card-style-class',
        ];

        // Example function for showing VIP card - you will need to define how this works
        // This could be an include or a component in your Blade template.
        $showVipCard = function ($id) {
            // Logic to determine if a card is VIP
        };

        return view('home', compact('getPrompts', 'getCategories', 'theme_skin', 'showVipCard'));
    }
}
