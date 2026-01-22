<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\backend\v1\User\UsercatalogueController;


Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('/user_catalogue', UsercatalogueController::class);
});
