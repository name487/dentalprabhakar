<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('patients', PatientController::class);

    Route::get('calendar', [AppointmentController::class, 'calendar'])->name('calendar');
    Route::resource('appointments', AppointmentController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('visits', VisitController::class)->only(['create', 'store']);
    Route::get('visits/{visit}/prescription', [VisitController::class, 'prescription'])->name('visits.prescription');
    Route::get('visits/{visit}/bill', [VisitController::class, 'bill'])->name('visits.bill');
    Route::get('visits/{visit}/{document}/download', [VisitController::class, 'download'])
        ->whereIn('document', ['prescription', 'bill'])->name('visits.download');
    Route::get('visits/{visit}/follow-up', [FollowUpController::class, 'create'])->name('visits.follow-up');
    Route::post('visits/{visit}/follow-up', [FollowUpController::class, 'store'])->name('visits.follow-up.store');
    Route::post('visits/{visit}/payments', [PaymentController::class, 'store'])->name('visits.payments.store');

    Route::get('catalog/{type?}', [CatalogController::class, 'index'])->whereIn('type', ['medicines', 'treatments'])->name('catalog.index');
    Route::patch('catalog/treatments/{treatment}/toggle', [CatalogController::class, 'toggle'])->name('catalog.treatments.toggle');
    Route::prefix('catalog/{type}')->whereIn('type', ['medicines', 'treatments'])->name('catalog.')->group(function (): void {
        Route::get('create', [CatalogController::class, 'create'])->name('create');
        Route::post('/', [CatalogController::class, 'store'])->name('store');
        Route::get('{id}/edit', [CatalogController::class, 'edit'])->whereNumber('id')->name('edit');
        Route::put('{id}', [CatalogController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('{id}', [CatalogController::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
});
