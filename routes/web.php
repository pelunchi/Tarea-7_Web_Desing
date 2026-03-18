<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;    // ← import
use App\Http\Controllers\ActivityController;   // ← import

Route::get('/', function () {
    return redirect()->route('subjects.index');
});

// Subjects CRUD
Route::resource('subjects', SubjectController::class);

// Activities anidadas bajo un subject
Route::resource('subjects.activities', ActivityController::class)
     ->except(['index', 'show']);