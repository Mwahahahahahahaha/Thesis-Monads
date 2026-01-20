<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\GoogleFormController;
use App\Http\Controllers\WelcomeController;

use Illuminate\Support\Facades\Route;
//use Inertia\Inertia;
//use Laravel\Fortify\Features;

Route::get('/about', [AboutController::class, 'index'])->name('About');

Route::get('/tutees', [GoogleFormController::class, 'index'])->name('Tutees');

Route::post('/data', [GoogleFormController::class, 'store']);

Route::get('/', [WelcomeController::class, 'index'])->name('Home');


//Route::get('dashboard', function () {
//    return Inertia::render('Dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
