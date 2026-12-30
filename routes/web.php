<?php

use App\Http\Controllers\NoDueController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('no-dues.index'));
Route::resource('no-dues', NoDueController::class)->parameters(['no-dues' => 'noDue']);
