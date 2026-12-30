<?php
use App\Http\Controllers\Organizer\TicketTypeController;
use App\Http\Controllers\Admin\EventApprovalController;
use App\Http\Controllers\Organizer\EventController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:organizer'])
    ->prefix('organizer')
    ->name('organizer.')
    ->group(function () {
        Route::resource('events', EventController::class)->except(['show']);
        Route::post('events/{event}/submit', [EventController::class, 'submit'])
            ->name('events.submit');

        Route::get('events/{event}/ticket-types/create', [TicketTypeController::class, 'create'])
            ->name('ticket-types.create');
        Route::post('events/{event}/ticket-types', [TicketTypeController::class, 'store'])
            ->name('ticket-types.store');
        Route::get('events/{event}/ticket-types/{ticketType}/edit', [TicketTypeController::class, 'edit'])
            ->name('ticket-types.edit');
        Route::put('events/{event}/ticket-types/{ticketType}', [TicketTypeController::class, 'update'])
            ->name('ticket-types.update');
        Route::delete('events/{event}/ticket-types/{ticketType}', [TicketTypeController::class, 'destroy'])
            ->name('ticket-types.destroy');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('events', [EventApprovalController::class, 'index'])->name('events.index');
        Route::post('events/{event}/approve', [EventApprovalController::class, 'approve'])->name('events.approve');
        Route::post('events/{event}/reject', [EventApprovalController::class, 'reject'])->name('events.reject');
    });

require __DIR__.'/auth.php';