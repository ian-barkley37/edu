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



    Route::get('/chat/{slug}', [NotImplementedController::class, 'show']);
    Route::get('/blog/posts/{slug}', [NotImplementedController::class, 'show']);
    Route::get('/blog/{slug}', [NotImplementedController::class, 'show']);

    Route::get('/new-chat/{slug}', [NotImplementedController::class, 'show']);
    Route::get('/recharge-credits/{id}', [NotImplementedController::class, 'show']);
    Route::get('/request-account', [NotImplementedController::class, 'show']);
    Route::get('/sign-in', [NotImplementedController::class, 'show']);
    Route::get('/sign-up', [NotImplementedController::class, 'show']);

    Route::get('/reset-password', [NotImplementedController::class, 'show']);
    Route::get('/logout', [NotImplementedController::class, 'show']);
    Route::get('/action', [NotImplementedController::class, 'show']);
    Route::get('/panel/view-chats/{slug}', [NotImplementedController::class, 'show']);
    Route::get('/panel', [NotImplementedController::class, 'show']);
    Route::get('/panel/my-invites', [NotImplementedController::class, 'show']);
    Route::get('/panel/my-account', [NotImplementedController::class, 'show']);
    Route::get('/panel/my-purchases', [NotImplementedController::class, 'show']);
    Route::get('/panel/my-purchases/{id_order}', [NotImplementedController::class, 'show']);
    Route::get('/panel/checkout-complete', [NotImplementedController::class, 'show']);
    Route::get('/download-chat/{ai}/{thread}', [NotImplementedController::class, 'show']);

    // 404 - Not Found
    Route::fallback(function() {
        return response()->view('_404', [], 404);
    });




Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
