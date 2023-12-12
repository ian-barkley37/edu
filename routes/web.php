<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotImplementedController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/ai-team', [App\Http\Controllers\AITeamController::class, 'index']);
Route::get('/ai-team/{slug}', [App\Http\Controllers\AITeamController::class, 'index']);
Route::get('/pricing', [App\Http\Controllers\PricingController::class, 'index']);
Route::get('/pages/{slug}', [App\Http\Controllers\PageController::class, 'show']);

Route::get('/panel', [App\Http\Controllers\PanelController::class, 'index'])->name('panel.index')->middleware('auth');
Route::get('/panel', [App\Http\Controllers\PanelController::class, 'index'])->name('panel.index')->middleware('auth');
Route::get('/panel/view-chats/{slug}', [App\Http\Controllers\PanelController::class, 'viewChats'])->name('panel.view-chats')->middleware('auth');
Route::get('/panel/my-invites', [App\Http\Controllers\PanelController::class, 'myInvites'])->name('panel.my-invites')->middleware('auth');
Route::get('/panel/my-account', [App\Http\Controllers\PanelController::class, 'myAccount'])->name('panel.my-account')->middleware('auth');
Route::get('/panel/my-purchases', [App\Http\Controllers\PanelController::class, 'myPurchases'])->name('panel.my-purchases')->middleware('auth');
Route::get('/panel/my-purchases/{id_order}', [App\Http\Controllers\PanelController::class, 'purchaseDetails'])->name('panel.purchase-details')->middleware('auth');
Route::get('/panel/checkout-complete', [App\Http\Controllers\PanelController::class, 'checkoutComplete'])->name('panel.checkout-complete')->middleware('auth');

Route::get('/chat/{slug}', [App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');

Route::get('/chat/{slug}/{thread}', [App\Http\Controllers\ChatController::class, 'thread'])->name('chat.thread');

Route::get('/messages/{threadid}', [App\Http\Controllers\ChatController::class, 'fetchMessages']);
Route::post('/messages/{threadid}', [App\Http\Controllers\ChatController::class, 'sendMessage']);


Route::get('/new-chat/{slug}', [NotImplementedController::class, 'show']);




    Route::get('/blog/posts/{slug}', [NotImplementedController::class, 'show']);
    Route::get('/blog/{slug}', [NotImplementedController::class, 'show']);

    Route::get('/recharge-credits/{id}', [NotImplementedController::class, 'show']);
    Route::get('/request-account', [NotImplementedController::class, 'show']);

    Route::get('/sign-up', [NotImplementedController::class, 'show']);


    Route::get('/action', [NotImplementedController::class, 'show']);

    Route::get('/download-chat/{ai}/{thread}', [NotImplementedController::class, 'show']);

    // 404 - Not Found
    Route::fallback(function() {
        return response()->view('_404', [], 404);
    });




Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('auth_home');

