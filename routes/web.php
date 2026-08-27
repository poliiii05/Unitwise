<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Phase 0 — base landing route. Real routes get added per phase
// (Auth in Phase 1, Properties in Phase 2, etc).
Route::get('/', function () {
    return Inertia::render('Welcome');
});
