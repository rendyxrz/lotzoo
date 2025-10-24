<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\User\EventController as UserEventController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\TicketController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

Route::get('/', function () {
    return view('home');
});

Route::get('/home', fn() => view('home'));
Route::get('/animals', fn() => view('animals'));
Route::get('/maps', fn() => view('maps'));
Route::get('/tiket', fn() => view('tiket')); 
Route::get('/events', [EventController::class, 'index']);

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'user') {
        return redirect()->route('user.dashboard');
    }

    abort(403);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::resource('events', EventController::class);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
});

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function(){
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    Route::get('/events', [UserEventController::class, 'index'])->name('events.index');
    Route::get('/events/{id}', [UserEventController::class, 'show'])->name('events.show');

    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/success/{order}', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/orders/{order}/download-ticket', [OrderController::class, 'downloadTicket'])->name('orders.download');

    Route::get('/my-tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/my-tickets/{order}/download', [TicketController::class, 'download'])->name('tickets.download');
});

require __DIR__.'/auth.php';
