<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\CarController;
use App\Http\Controllers\PartController;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');


Route::controller(CarController::class)->name('cars.')->prefix('cars')->group(function () {
	Route::get('/', 'index')->name('index');
	Route::post('/', 'store')->name('store');
	Route::get('/{car}', 'show')->name('show');
	Route::patch('/{car}', 'update')->name('update');
	Route::delete('/{car}', 'destroy')->name('destroy');
});

Route::controller(PartController::class)->name('parts.')->prefix('parts')->group(function () {
	Route::get('/', 'index')->name('index');
	Route::post('/', 'store')->name('store');
	Route::patch('/{part}', 'update')->name('update');
	Route::delete('/{part}', 'destroy')->name('destroy');
});