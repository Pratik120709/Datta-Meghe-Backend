<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PageApiController;
use App\Http\Controllers\Api\MicroPageApiController;


Route::get('/pages/{slug}', [PageApiController::class, 'show']);

// Route::get(
//     '/page-sections/{pageSectionId}/micro-pages',
//     [MicroPageApiController::class, 'index']
// );

Route::get(
    '/pages/{pageSlug}/micro-pages/{microSlug}',
    [MicroPageApiController::class, 'showBySlug']
);