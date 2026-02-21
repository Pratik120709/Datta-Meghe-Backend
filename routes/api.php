<?php

use App\Http\Controllers\Api\HomeNoticeController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\MicroPageApiController;
use App\Http\Controllers\Api\PageApiController;
use App\Http\Controllers\Api\ProgramApiController;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\UserController;

use App\Http\Controllers\Api\SectionApiController;
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\Route;

// page API
Route::get('/pages/{slug}', [PageApiController::class, 'show']);

// Route::get(
//     '/page-sections/{pageSectionId}/micro-pages',
//     [MicroPageApiController::class, 'index']
// );

// Micro-page API
Route::get(
    '/pages/{pageSlug}/micro-pages/{microSlug}',
    [MicroPageApiController::class, 'showBySlug']
); 

// Menu API
Route::get('/menus', [MenuController::class, 'index']);
Route::get('/menus/Header', [MenuController::class, 'Header']);
Route::get('/menus/Footer', [MenuController::class, 'Footer']);

Route::get('/sections', [SectionApiController::class, 'sectionData']);


// Announcement and bulletin API
Route::get('/home-notices', [HomeNoticeController::class, 'index']);
// Route::get('/programs/{slug}', [ProgramApiController::class, 'show']);

// Programs
Route::get('/programs/{slug}', [ProgramApiController::class, 'getPrograms']);

// Swagger API routes
// Route::get('/users', [UserController::class, 'index']);
Route::get('/test', [TestController::class, 'index']);

Route::get('/users', [TestController::class, 'index']);

Route::get('/download-swagger', function () {
    return response()->download(storage_path('api-docs/api-docs.json'));
});