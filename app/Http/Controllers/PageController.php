<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    /**
     * Display the specified page content.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        // Attempt to retrieve the page by its slug
        $page = Page::where('slug', $slug)->firstOrFail();

        // Return the view and pass the page content to it
        return view('page', compact('page'));
    }
}
