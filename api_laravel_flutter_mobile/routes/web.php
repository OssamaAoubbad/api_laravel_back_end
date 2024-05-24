<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ConseillerController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\EtudiantController;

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
    // Admin /dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/etudiant', [EtudiantController::class, 'index'])->name('etudiants.index');
    Route::get('/etudiant/{etudiant}/edit', [EtudiantController::class, 'edit'])->name('etudiants.edit');
    Route::put('/etudiant/{etudiant}', [EtudiantController::class, 'update'])->name('etudiants.update');
    Route::delete('/etudiant/{etudiant}', [EtudiantController::class, 'destroy'])->name('etudiants.destroy');
    Route::get('/conseiller', [UserController::class, 'getConseiller'])->name('conseiller');
    Route::get('/appointment', [AppointmentsController::class, 'getAppointments'])->name('appointment');
    Route::get('/event', [EventController::class, 'getEvents'])->name('event');
    // Calendar
    Route::get('/calendar', [EventController::class, 'showCalenderier'])->name('calendar');
    Route::get('/calendar-event', [EventController::class, 'showCalendar']);
    Route::post('/calendar-crud-ajax', [EventController::class, 'calendarEvents']);
    // Events
    Route::get('/events/create', [EventController::class, 'create'])->name('event.create');
    Route::post('/events/store', [EventController::class, 'store'])->name('event.store');
    Route::put('/events/{id}', [EventController::class, 'update'])->name('event.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('event.destroy');
    Route::post('/events/{eventId}/remove/{userId}', [EventRegistrationController::class, 'remove'])->name('events.remove');
    // Conseiller
    Route::resource('conseillers', ConseillerController::class);
    Route::get('/conseiller/create', [ConseillerController::class, 'create'])->name('conseillers.create');
    Route::post('/conseiller/store', [ConseillerController::class, 'store'])->name('conseillers.store');
    Route::put('/conseiller/{id}', [ConseillerController::class, 'update'])->name('conseillers.update');
    Route::delete('/conseiller/{conseiller}', [ConseillerController::class, 'destroy'])->name('conseillers.destroy');
});
