<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PageApiController;


Route::get('/pages/{slug}', [PageApiController::class, 'show']);