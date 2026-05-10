<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;

/*
|--------------------------------------------------------------------------
| Public Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingPageController::class, 'landing'])
    ->name('landing');

Route::get('/landing', function () {
    return redirect('/');
});

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // protected routes here

});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
