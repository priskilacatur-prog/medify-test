<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterItemsController;

Auth::routes();

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Master Items (CRUD CLEAN)
|--------------------------------------------------------------------------
*/

// INDEX
Route::get('/master-items', [MasterItemsController::class, 'index'])
    ->name('master-items.index');

// CREATE
Route::get('/master-items/create', [MasterItemsController::class, 'create'])
    ->name('master-items.create');

Route::post('/master-items', [MasterItemsController::class, 'store'])
    ->name('master-items.store');

// EDIT
Route::get('/master-items/{id}/edit', [MasterItemsController::class, 'edit'])
    ->name('master-items.edit');

Route::put('/master-items/{id}', [MasterItemsController::class, 'update'])
    ->name('master-items.update');

// DELETE (WAJIB pakai DELETE, bukan GET)
Route::delete('/master-items/{id}', [MasterItemsController::class, 'destroy'])
    ->name('master-items.destroy');

/*
|--------------------------------------------------------------------------
| OPTIONAL FEATURES (kalau masih dipakai)
|--------------------------------------------------------------------------
*/

// SEARCH
Route::get('/master-items/search', [MasterItemsController::class, 'search'])
    ->name('master-items.search');

// DETAIL VIEW (kalau memang masih dipakai)
Route::get('/master-items/view/{kode}', [MasterItemsController::class, 'singleView'])
    ->name('master-items.view');

// RANDOM UPDATE (opsional, untuk testing)
Route::get('/master-items/update-random-data', [MasterItemsController::class, 'updateRandomData']);