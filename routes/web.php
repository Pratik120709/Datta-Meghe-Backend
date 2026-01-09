<?php

use Livewire\Volt\Volt;
use Laravel\Fortify\Features;
use App\Livewire\Post\AllCards;
use App\Livewire\Pages\PagesCrud;
use App\Livewire\Post\SubPageForm;
use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\PageSectionsCrud;
use App\Livewire\MicroPages\MicroPageCrud;
use App\Livewire\Post\ProgramDepatmentCard;
use App\Http\Controllers\Api\PageApiController;
Route::get('/', function () {
    return view('livewire.auth.login');
})->name('home');

Route::get('/register', function () {
    return view('livewire.auth.register');
})->name('register');




/*
|------------------------
| Admin Routes
|------------------------
*/
Route::middleware(['auth', 'active', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/pages', PagesCrud::class)
        ->name('admin.pages');

    Route::get('/admin/pages/{page}/sections', PageSectionsCrud::class)
        ->name('admin.page.sections');

    Route::get('/admin/pages/{section}/micro-pages',MicroPageCrud::class)->name('admin.micro.pages');

    Route::prefix('admin/posts')->group(function () {
    Route::get('/', ProgramDepatmentCard::class)->name('posts.index');
    // Route::get('/create', PostForm::class)->name('post.create');

    // Route::get('/list/{page}/{category}', ProgramDepatmentCard::class)
    //     ->name('post.list');

    // Route::get('/create-sub/{post}', PostFormProgramDepatmentCard::class)
    //     ->name('post.create.sub');
});

});


/*
|------------------------
| Super Admin Routes
|------------------------
*/
Route::middleware(['auth', 'active', 'role:super_admin'])->group(function () {

    Route::get('/super-admin/dashboard', function () {
        return view('super-admin.dashboard');
    })->name('super.dashboard');

    Route::get('/super-admin/pages', PagesCrud::class)
        ->name('super.pages');

    Route::get('/super-admin/pages/{page}/sections', PageSectionsCrud::class)
        ->name('super.page.sections');
        
    Route::get('/super-admin/pages/{section}/micro-pages',MicroPageCrud::class)->name('super.micro.pages');

    Route::prefix('super-admin/posts')->group(function () {
    Route::get('/', ProgramDepatmentCard::class)->name('post.index');
    });
    Route::get('/super-admin/posts/{page}/{section}/cards',AllCards::class)->name('super.posts.cards');
    Route::get(
    '/super-admin/posts/{page}/{section}/{slug}',
    SubPageForm::class
    )->name('super.posts.subpage');


});



Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});