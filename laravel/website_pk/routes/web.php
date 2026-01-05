<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationMemberController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UserController;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/structure', [PageController::class, 'structure'])->name('structure');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/articles', [PublicNewsController::class, 'index'])->name('article.index');
Route::get('/articles/{slug}', [PublicNewsController::class, 'show'])->name('article.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');

// Route::get('/dashboard', function () {
//     return view('components.admin');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/verify-email-notice', function () {
    return view('auth.verify-email-notice');
})->name('verification.notice.public');



Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    
    Route::middleware('admin')->group(function () {
        Route::resource('sliders', SliderController::class)->except(['show']);
        Route::resource('sliders', SliderController::class)->except(['show']);
        
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/settings/home-about', [SettingController::class, 'editHomeAbout'])->name('settings.home-about.edit');
        Route::patch('/settings/home-about', [SettingController::class, 'updateHomeAbout'])->name('settings.home-about.update');
        Route::get('/settings/vision-mission', [SettingController::class, 'editVisionMission'])->name('settings.vision-mission.edit');
        Route::patch('/settings/vision-mission', [SettingController::class, 'updateVisionMission'])->name('settings.vision-mission.update');
        
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('galleries', GalleryController::class)->except(['show', 'edit', 'update']);

        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::delete('/messages/{messages}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/authors/pending', [UserController::class, 'pendingApproval'])->name('authors.pending');
        Route::patch('/authors/{user}/approve', [UserController::class, 'approve'])->name('authors.approve');

        
        
    });
    Route::resource('news', NewsController::class);

    Route::resource('divisions', DivisionController::class)->only(['index', 'edit', 'update']);


    Route::resource('organization-members', OrganizationMemberController::class)->except(['show']);
});



require __DIR__.'/auth.php';
