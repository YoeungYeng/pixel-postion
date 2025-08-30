<?php

use Illuminate\Support\Facades\Route;

Route::get ('/', [\App\Http\Controllers\JobsController::class, 'index']);
Route::get ('/job', [\App\Http\Controllers\JobsController::class, 'create']);
Route::post('/job', [\App\Http\Controllers\JobsController::class, 'store']);

Route::middleware ('guest')->group (function () {
    // register
    Route::get ('/register', [\App\Http\Controllers\RegisterController::class, 'create']);
    Route::post ('/register', [\App\Http\Controllers\RegisterController::class, 'store']);
    // login
    Route::get ('/login', [\App\Http\Controllers\SessionController::class, 'create']);
    Route::post ('/login', [\App\Http\Controllers\SessionController::class, 'store']);
});
// logout
Route::delete ('/logout', [\App\Http\Controllers\SessionController::class, 'destroy'])->middleware ('auth');

// search controller
Route::get ('/search', \App\Http\Controllers\SearchController::class);
Route::get('/tags/{tag:name}', \App\Http\Controllers\TagController::class);

