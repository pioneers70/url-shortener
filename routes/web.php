<?php

use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/app');
});

Route::get('/{code}', RedirectController::class)
    ->where('code', '[0-9a-zA-Z]+')
    ->name('links.redirect');
