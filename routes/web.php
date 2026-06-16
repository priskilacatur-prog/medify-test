<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterItemsController;

Auth::routes();

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Master Items
|--------------------------------------------------------------------------
*/

// Halaman daftar item
Route::get('/master-items', [MasterItemsController::class, 'index']);

// Ajax search datatable
Route::get('/master-items/search', [MasterItemsController::class, 'search']);

// Form tambah & edit
Route::get(
    '/master-items/form/{method}/{id?}',
    [MasterItemsController::class, 'formView']
);

// Submit tambah & edit
Route::post(
    '/master-items/form/{method}/{id?}',
    [MasterItemsController::class, 'formSubmit']
);

// Detail item
Route::get(
    '/master-items/view/{kode}',
    [MasterItemsController::class, 'singleView']
);

// Hapus item
Route::get(
    '/master-items/delete/{id}',
    [MasterItemsController::class, 'delete']
);

// Generate data random
Route::get(
    '/master-items/update-random-data',
    [MasterItemsController::class, 'updateRandomData']
);