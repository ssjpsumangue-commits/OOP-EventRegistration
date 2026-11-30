<?php

use App\Http\Controllers\{AdminController, EventController, ProfileController, RegistrationController};
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => auth()->user()->isStaff() ? redirect()->route('admin.dashboard') : redirect()->route('my-tickets'))->name('dashboard');
    Route::get('/my-tickets', [RegistrationController::class, 'index'])->name('my-tickets');
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');
    Route::post('/registrations/{registration}/cancel', [RegistrationController::class, 'cancel'])->name('registrations.cancel');
    Route::get('/tickets/{ticket}', [RegistrationController::class, 'ticket'])->name('tickets.show');
    Route::get('/tickets/{ticket}/certificate', [RegistrationController::class, 'certificate'])->name('tickets.certificate');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class,'dashboard'])->name('dashboard');
    Route::get('/events', [EventController::class,'manage'])->name('events.index');
    Route::get('/events/create', [EventController::class,'create'])->name('events.create');
    Route::post('/events', [EventController::class,'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class,'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class,'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class,'destroy'])->name('events.destroy');
    Route::post('/events/{event}/sessions', [EventController::class,'addSchedule'])->name('events.sessions.store');
    Route::delete('/events/{event}/sessions/{schedule}', [EventController::class,'deleteSchedule'])->name('events.sessions.destroy');
    Route::put('/events/{event}/sessions/{schedule}', [EventController::class,'updateSchedule'])->name('events.sessions.update');
    Route::post('/events/{event}/ticket-types', [AdminController::class,'saveTicketType'])->name('events.ticket-types.store');
    Route::put('/events/{event}/ticket-types/{ticketType}', [AdminController::class,'saveTicketType'])->name('events.ticket-types.update');
    Route::delete('/events/{event}/ticket-types/{ticketType}', [AdminController::class,'deleteTicketType'])->name('events.ticket-types.destroy');
    Route::get('/attendees', [AdminController::class,'attendees'])->name('attendees');
    Route::get('/users', [AdminController::class,'users'])->name('users');
    Route::put('/users/{user}', [AdminController::class,'updateUser'])->name('users.update');
    Route::get('/speakers', [AdminController::class,'speakers'])->name('speakers');
    Route::post('/speakers', [AdminController::class,'saveSpeaker'])->name('speakers.store');
    Route::put('/speakers/{speaker}', [AdminController::class,'saveSpeaker'])->name('speakers.update');
    Route::delete('/speakers/{speaker}', [AdminController::class,'deleteSpeaker'])->name('speakers.destroy');
    Route::get('/check-in', [AdminController::class,'checkin'])->name('checkin');
    Route::post('/check-in', [AdminController::class,'checkinStore'])->name('checkin.store');
    Route::get('/cashflow', [AdminController::class,'cashflow'])->name('cashflow');
    Route::get('/reports', [AdminController::class,'reports'])->name('reports');
});

require __DIR__.'/auth.php';
