<?php

use App\Https\Controllers\BagController;
use App\Models\Bag;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('bag');
})->name('bag');


Route::post('/submit', ['BagController::class, 'submit])->name('bag.submit');

Route::get('/semua', [BagController::class, 'tampil'])->name('bag.tampil');
Route::get('/semua/{id}', [BagController::class, 'satuan']);


