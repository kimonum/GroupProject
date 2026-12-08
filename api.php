<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;

Route::post('/groups', [GroupController::class, 'store']);