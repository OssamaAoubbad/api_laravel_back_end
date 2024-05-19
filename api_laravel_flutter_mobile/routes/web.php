<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ConseillerController;



use App\Http\Controllers\EventRegistrationController;

use App\Http\Controllers\AppointmentsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    //admin /dashboard
    Route::get('/dashboard',[AdminController::class,'index'])->name('dashboard');
    Route::get('/etudiant',[UserController::class,'getEtudiant'])->name('etudiant');
    Route::get('/conseiller',[UserController::class,'getConseiller'])->name('conseiller');
    Route::get('/appointment',[AppointmentsController::class,'getAppointments'])->name('appointment');
    Route::get('/event',[EventController::class,'getEvents'])->name('event');
    //calendar
    Route::get('/calendar', [EventController::class, 'showCalenderier'])->name('calendar');
    Route::get('/calendar-event', [EventController::class, 'showCalendar']);
    Route::post('/calendar-crud-ajax', [EventController::class, 'calendarEvents']);
    //evenments
    Route::get('/events/create', [EventController::class,'create'])->name('event.create');
    Route::post('/events/store', [EventController::class,'store'])->name('event.store');
    Route::put('/events/{id}', [EventController::class,'update'])->name('event.update');
    Route::delete('/events/{event}', [EventController::class,'destroy'])->name('event.destroy');
    Route::post('/events/{eventId}/remove/{userId}', [EventRegistrationController::class, 'remove'])->name('events.remove');

    

    //conseiller
    Route::get('/conseiller/create', [ConseillerController::class,'create'])->name('conseiller.create');
    Route::post('/conseiller/store', [ConseillerController::class,'store'])->name('conseiller.store');
    Route::put('/conseiller/{id}', [ConseillerController::class,'update'])->name('conseiller.update');
    Route::delete('/conseiller/{conseiller}', [ConseillerController::class,'destroy'])->name('conseiller.destroy');

});
