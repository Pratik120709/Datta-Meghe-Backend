<?php

use App\Http\Controllers\Auth\MaskedLoginController;
use App\Livewire\AnnouncementsBulletin\AnnouncementBulletinCrud; 
use App\Livewire\AnnouncementsBulletin\Category;
use App\Livewire\Menus\MenusCrud;
use App\Livewire\MicroPages\IndependentMicroPages;
use App\Livewire\MicroPages\MicroPageCrud;
use App\Livewire\MicroPages\Sections;
use App\Livewire\Pages\PagesCrud;
use App\Livewire\Pages\PageSectionsCrud;
use App\Livewire\Post\AllCards;
use App\Livewire\Post\ProgramDepatmentCard;
use App\Livewire\Post\SubPageForm;
use App\Livewire\Programs\ProgramCrud;
use App\Livewire\Programs\ProgramTabs;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;


Route::get('/', function () {
    return view('livewire.auth.login');
})->name('home');

Route::get('/register', function () {
    return view('livewire.auth.register');
})->name('register');
// Route::post('/login', [MaskedLoginController::class, 'login'])->name('login');
Route::post('/login', [MaskedLoginController::class, 'login'])->name('masked.login');





/*
|------------------------
| Admin Routes
|------------------------
*/
Route::middleware(['auth', 'active', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/pages', PagesCrud::class)->name('admin.pages');

    Route::get('/admin/pages/{page}/sections', PageSectionsCrud::class)->name('admin.page.sections');
    Route::get('/admin/independet-micro-pages', IndependentMicroPages::class)->name('admin.independent-pages');

    Route::get('/admin/pages/{section}/micro-pages',MicroPageCrud::class)->name('admin.micro.pages');

    Route::prefix('admin/posts')->group(function () {
    Route::get('/', ProgramDepatmentCard::class)->name('posts.index');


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
    
    Route::get('/super-admin/pages', PagesCrud::class)->name('super.pages');

    Route::get('/super-admin/pages/{page}/sections', PageSectionsCrud::class)->name('super.page.sections');

    Route::get('/super-admin/pages/{pageSectionId}/micro-pages',MicroPageCrud::class)->name('super.micro.pages');
        
    Route::get('/super-admin/menus', MenusCrud::class)->name('super.menus');

    Route::get('/super-admin/independet-micro-pages', IndependentMicroPages::class)->name('super.independent-pages');
    Route::get(
    '/super-admin/page-sections/{pageSection}/independent-micro-pages',
    IndependentMicroPages::class
    )->name('super.independent.micro.page');


    Route::get('/super-admin/page/{page}/independent-page-section',Sections::class)->name('super.independent.sections');

    Route::get('/super-admin/announcements-bulletin',AnnouncementBulletinCrud::class)->name('super.announcements-bulletin');
    Route::get('/super-admin/categories', Category::class)->name('super.categories');

    Route::prefix('super-admin')->group(function () {
        Route::get('/programs/{page}/tabs', ProgramTabs::class)
            ->name('super.programs.tabs');
        Route::get('/programs', ProgramCrud::class)
            ->name('super.programs');

    });



     


// Route::get(
//     '/super-admin/page-sections/{pageSection}/independent-micro-pages',
//     IndependentMicroPages::class
// )->name('super.independent.micro.page');




    Route::prefix('super-admin/posts')->group(function () {
    Route::get('/', ProgramDepatmentCard::class)->name('post.index');});
    Route::get('/super-admin/posts/{page}/{section}/cards',AllCards::class)->name('super.posts.cards');
    Route::get('/super-admin/posts/{page}/{section}/{slug}',SubPageForm::class)->name('super.posts.subpage');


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