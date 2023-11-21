<?php
namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use App\Models\Prompt;
use App\Models\Category; // Assume you have a Category model

class AITeamController extends Controller
{
    public function index($slug = null)
    {
        // You can use a service or repository to handle these operations if preferred
        $prompts = (new Prompt)->getListFront(); // Fetch all prompts or implement filtering logic based on the slug
        $categories = (new Category)->getListFront(); // Fetch all categories
        $getMenuName = (new Menu())->find(2); // Fetch all menu


        // Return the view with the data
        return view('ai-team', compact('prompts', 'categories', 'getMenuName'));
    }
}
