<?php

use App\Http\Controllers\AvisController;
use App\Http\Controllers\EventAttendanceController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Mail\EventAttendanceConfirmation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/events/create', function () {
    return view('events.create');
})->middleware(['auth'])->name('events.create');

Route::get('/avis/register/{event}/{guest}', [AvisController::class, 'getRegistration'])->name('avis.register')->middleware(['signed']);
Route::post('/avis/register/{event}/{guest}', [AvisController::class, 'storeRegistration'])->name('avis.register')->middleware(['signed']);

Route::post('/events/create', [EventController::class, 'store'])->middleware(['auth'])->name('events.store');

Route::get('/', [EventController::class, 'index'])->name('home');

Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{id}/register', [EventController::class, 'register'])->name('events.register');
Route::post('/events/{id}/register', [EventController::class, 'storeRegistration'])->name('events.register.store');
Route::get('/events/{event}/confirmation/{registration}', [EventController::class, 'confirmation'])->name('events.confirmation');
Route::get('/invitation/decline/{id}', [EventAttendanceController::class, 'decline'])
    ->name('invitation.decline');


Route::get('/events/{id}/register/mail', [EventController::class, 'registerByMail'])->name('events.register.mail')->middleware(['auth']);
Route::post('/events/{id}/register/mail', [EventController::class, 'storeByMail'])->name('events.register.mail.store')->middleware(['auth']);

Route::get('/test-mail', function () {
    $event = \App\Models\Event::first();
    $registration = \App\Models\Registration::first();

    Mail::to($registration->contact_email)->send(new EventAttendanceConfirmation($event, $registration));

    return 'Email de confirmation envoyé à ' . $registration->contact_email;
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
