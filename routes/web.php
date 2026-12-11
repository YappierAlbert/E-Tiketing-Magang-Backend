<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HelpdeskTicketController;
use App\Http\Controllers\OfficerTicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )
        ->name('dashboard');

    Route::get(
        'attachments/{attachment}/download',
        [AttachmentController::class, 'download']
    )->name('attachments.download');
});

Route::middleware([
    'auth',
    'role:Super Admin'
])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('categories', CategoryController::class);
});

Route::middleware([
    'auth',
    'role:Helpdesk'
])->prefix('helpdesk')->name('helpdesk.')->group(function () {
    Route::resource('tickets', HelpdeskTicketController::class)
        ->only([
            'index',
            'show',
        ]);

    Route::put(
        'tickets/{ticket}/assign',
        [HelpdeskTicketController::class, 'assign']
    )->name('tickets.assign');
});

Route::middleware([
    'auth',
    'role:Petugas'
])->prefix('officer')
    ->name('officer.')->group(function () {
        Route::resource(
            'tickets',
            OfficerTicketController::class
        )->only([
            'index',
            'show',
        ]);

        Route::put(
            'tickets/{ticket}/status',
            [OfficerTicketController::class, 'updateStatus']
        )->name('tickets.status');

        Route::post(
            'tickets/{ticket}/result',
            [OfficerTicketController::class, 'uploadResult']
        )->name('tickets.result');
    });

Route::middleware([
    'auth',
    'role:Pemohon'
])->group(function () {
    Route::resource(
        'tickets',
        TicketController::class
    )->only([
        'index',
        'create',
        'store',
        'show',
    ]);
});

require __DIR__ . '/auth.php';
