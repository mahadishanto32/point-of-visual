<?php

use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CtaSectionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FileManagerController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\PortfolioCategoryController;
use App\Http\Controllers\Admin\PortfolioProjectController;
use App\Http\Controllers\Admin\ProcessStepController;
use App\Http\Controllers\Admin\SeoSettingController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\StudioFeatureController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [HomeController::class, 'storeContact'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('seo-settings', [SeoSettingController::class, 'index'])->name('seo-settings.index');
        Route::put('seo-settings', [SeoSettingController::class, 'update'])->name('seo-settings.update');

        Route::get('hero-sections', [HeroSectionController::class, 'index'])->name('hero-sections.index');
        Route::put('hero-sections', [HeroSectionController::class, 'update'])->name('hero-sections.update');

        Route::get('about-sections', [AboutSectionController::class, 'index'])->name('about-sections.index');
        Route::put('about-sections', [AboutSectionController::class, 'update'])->name('about-sections.update');

        Route::get('cta-sections', [CtaSectionController::class, 'index'])->name('cta-sections.index');
        Route::put('cta-sections', [CtaSectionController::class, 'update'])->name('cta-sections.update');

        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('file-managers', FileManagerController::class)->except(['show']);
        Route::resource('portfolio-categories', PortfolioCategoryController::class)->except(['show']);
        Route::resource('portfolio-projects', PortfolioProjectController::class)->except(['show']);
        Route::resource('process-steps', ProcessStepController::class)->except(['show']);
        Route::resource('studio-features', StudioFeatureController::class)->except(['show']);
        Route::resource('faqs', FaqController::class)->except(['show']);
        Route::resource('social-links', SocialLinkController::class)->except(['show']);
        Route::resource('testimonials', TestimonialController::class)->except(['show']);

        Route::resource('contact-messages', ContactMessageController::class)
            ->only(['index', 'show', 'update', 'destroy']);
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
