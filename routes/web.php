<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterItemsController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Master Items
Route::get('/master-items', [MasterItemsController::class, 'index'])->name('master-items.index');
Route::get('/master-items/search', [MasterItemsController::class, 'search'])->name('master-items.search');
Route::get('/master-items/form/{method}/{id?}', [MasterItemsController::class, 'formView'])->name('master-items.form');
Route::post('/master-items/form/{method}/{id?}', [MasterItemsController::class, 'formSubmit'])->name('master-items.submit');
Route::get('/master-items/view/{kode}', [MasterItemsController::class, 'singleView'])->name('master-items.single');
Route::get('/master-items/delete/{id}', [MasterItemsController::class, 'delete'])->name('master-items.delete');
Route::get('/master-items/update-random-data', [MasterItemsController::class, 'updateRandomData'])->name('master-items.update-random');

// Categories
Route::resource('categories', CategoryController::class);
Route::get('/categories/{id}/print', [CategoryController::class, 'print'])->name('categories.print');
