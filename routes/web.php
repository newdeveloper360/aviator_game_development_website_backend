<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Backend\BlogController as BackendBlogController;
use App\Http\Controllers\Backend\ContactController as BackendContactController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\FaqController as BackendFaqController;
use App\Http\Controllers\Backend\PageController as BackendPageController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\UserSettingController;
use App\Http\Controllers\Frontend\BlogController as FrontendBlogController;
use App\Http\Controllers\Frontend\ContactController as FrontendContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController as FrontendPageController;
use App\Http\Controllers\Frontend\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('site.maintenance')->name('frontend.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/blog/page/{page}', [FrontendBlogController::class, 'index'])->where('page', '[2-9][0-9]*')->name('blog.page');
    Route::get('/blog', [FrontendBlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [FrontendBlogController::class, 'show'])->name('blog.show');
    Route::get('/about-us', [FrontendPageController::class, 'about'])->name('about');
    Route::get('/faq', [FrontendPageController::class, 'faq'])->name('faq');
    Route::get('/service', [FrontendPageController::class, 'service'])->name('service');
    Route::get('/contact-us', [FrontendContactController::class, 'index'])->name('contact');
    Route::post('/contact-us', [FrontendContactController::class, 'store'])->name('contact.store');
    Route::get('/page/{slug}', [FrontendPageController::class, 'dynamic'])->name('page.show');
    Route::view('/team', 'frontend.pages.team')->name('team');
});

Route::prefix('admin')->middleware(['auth', 'admin'])->name('backend.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('blogs/editor-upload-image', [BackendBlogController::class, 'uploadEditorImage'])->name('blogs.editor-upload-image');
        Route::resource('blogs', BackendBlogController::class)->except('show');
        Route::resource('pages', BackendPageController::class)->except('show');
        Route::resource('faqs', BackendFaqController::class)->except('show');
        Route::get('/contacts', [BackendContactController::class, 'index'])->name('contacts.index');
        Route::patch('/contacts/{contact}/status', [BackendContactController::class, 'updateStatus'])->name('contacts.status');
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/user/password', [UserSettingController::class, 'editPassword'])->name('user.password.edit');
        Route::post('/user/password', [UserSettingController::class, 'updatePassword'])->name('user.password.update');
});
