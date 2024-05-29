<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ChatController;

use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\ConseillerController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;

use App\Http\Controllers\EventRegistrationController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('/login',[UserController::class,'login']);
Route::post('/register',[UserController::class,'register']);



Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/events/{eventId}/register', [EventRegistrationController::class, 'register']);
    Route::post('/events/{eventId}/unregister', [EventRegistrationController::class, 'unregister']);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/book',[AppointmentsController::class,'store']);
    Route::post('/feed',[FeedbackController::class,'store']);
    Route::post('/fav', [UserController::class, 'storeFavDoc']);

    //user login and signup
    Route::post('/logout', [UserController::class, 'logout']);
    Route::get('/user',[UserController::class,'index']);


    Route::get('/appointments',[AppointmentsController::class,'index']);

});

// Routes for Conseillers
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/conseillers', [ConseillerController::class, 'index']);
    Route::get('/conseillers/{id}', [ConseillerController::class, 'show']);
    Route::put('/conseillers/{id}', [ConseillerController::class, 'update']);
    Route::delete('/conseillers/{id}', [ConseillerController::class, 'destroy']);
    Route::post('/conseillers/logout', [ConseillerController::class, 'logout']);
     Route::post('/conseillers/login', [ConseillerController::class, 'login']);
     Route::get('/conseillers', [UserController::class, 'getConseillers']);

});


// Routes for Conseillers
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/event/{id}', [EventController::class, 'show']);


});

// for chat
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/conversations', [ConversationController::class, 'index']);
    Route::post('/conversations', [ConversationController::class, 'store']);
    Route::delete('/conversations/{id}', [ConversationController::class, 'destroy']); // Add this line
    Route::get('/conversations/{conversation}/messages', [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store']);
});



