<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuController;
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

Route::get('/menus', [MenuController::class, 'index']);
Route::get('/menus/Header', [MenuController::class, 'Header']);
Route::get('/menus/Footer', [MenuController::class, 'Footer']);