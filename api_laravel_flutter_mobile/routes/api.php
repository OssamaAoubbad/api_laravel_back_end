<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\NotificationController;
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
//feedback
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/feed',[FeedbackController::class,'store']);



});
Route::middleware('auth:sanctum')->group(function(){
    //user login and signup
    Route::post('/logout', [UserController::class, 'logout']);
    Route::get('/user',[UserController::class,'index']);
    Route::put('/user', [UserController::class, 'updateProfile']);
    Route::post('/user/profile-photo', [UserController::class, 'updateProfilePhoto']);


});
// Routes for appointments
Route::middleware('auth:sanctum')->group(function() {
    // List all appointments for the authenticated user
    Route::get('/appointments', [AppointmentsController::class, 'index']);
    // Book a new appointment
    Route::post('/book', [AppointmentsController::class, 'store']);
    // Update a specific appointment
    Route::put('/appointments/{id}', [AppointmentsController::class, 'update']);
    // Delete a specific appointment
    Route::delete('/appointments/{id}', [AppointmentsController::class, 'destroy']);
    
   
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



Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/calendar/{conseiller_id}', [CalendarController::class, 'index']);
    Route::get('/calendar/data/{conseiller_id}', [CalendarController::class, 'fetchCalendarData']);
    Route::post('/calendar/remove-past-days/{conseiller_id}', [CalendarController::class, 'removePastDays']);
    Route::post('/calendar/update/{conseiller_id}', [CalendarController::class, 'updateCalendar']);
    Route::post('/calendar/update-reservation/{conseiller_id}', [CalendarController::class, 'updateReservation']);

    
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'fetchUserNotifications']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
});
