<?php

use App\Http\Controllers\SimplexController;

Route::get('/', [SimplexController::class, 'index']);
Route::post('/solve', [SimplexController::class, 'solve'])->name('solve.simplex');

