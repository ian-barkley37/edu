<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelController extends Controller
{
    /**
     * Display the user's panel.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user(); // Get the currently authenticated user

        // Assuming you want to pass some user data to the view
        return view('panel.index', compact('user'));
    }


    public function viewChats($slug)
    {
        // Your logic to view chats
        return view('panel.view-chats', compact('slug'));
    }

    public function myInvites()
    {
        // Your logic for my-invites
        return view('panel.my-invites');
    }

    public function myAccount()
    {
        // Your logic for my-account
        return view('panel.my-account');
    }

    public function myPurchases()
    {
        // Your logic for my-purchases
        return view('panel.my-purchases');
    }

    public function purchaseDetails($id_order)
    {
        // Your logic for purchase details
        return view('panel.purchase-details', compact('id_order'));
    }

    public function checkoutComplete()
    {
        // Your logic for checkout-complete
        return view('panel.checkout-complete');
    }
}
