<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return redirect()->route('tickets.index');
});

Route::resource('tickets', TicketController::class)->names([
    'index' => 'tickets.index',
    'create' => 'tickets.create',
    'store' => 'tickets.store',
    'edit' => 'tickets.edit',
    'update' => 'tickets.update',
    'destroy' => 'tickets.destroy',
]);
