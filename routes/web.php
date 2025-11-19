<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Tickets\TicketList;
use App\Livewire\Admin\Tickets\AdminKanban;

Route::view('/', 'welcome');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::redirect('/', '/tickets');

Route::middleware('auth')->group(function () {
    Route::get('/tickets', TicketList::class)->name('tickets.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tickets', AdminKanban::class)->name('tickets.kanban');
});


require __DIR__.'/auth.php';
