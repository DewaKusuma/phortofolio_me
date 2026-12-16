<?php

use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\QualityAssuranceController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/experience', [PageController::class, 'experience'])->name('experience');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/quality-assurance', [QualityAssuranceController::class, 'index'])->name('qa.index');
Route::get('/quality-assurance/{slug}', [QualityAssuranceController::class, 'show'])->name('qa.show');
Route::get('/resume', [PageController::class, 'resume'])->name('resume');
Route::get('/resume/download', [PageController::class, 'downloadResume'])->name('resume.download');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/locale/{locale}', [PageController::class, 'switchLocale'])->name('locale.switch');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
