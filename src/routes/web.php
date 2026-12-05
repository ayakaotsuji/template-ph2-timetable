<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TimetableEntryController;

Route::get('/timetable', [
    TimetableController::class, 'index'
]);
Route::get('/entries', [TimetableEntryController::class, 'index']);

