
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BusinessProjectController;
use App\Http\Controllers\BusinessSourceController;
use App\Http\Controllers\BusinessFactController;
use App\Http\Controllers\WebsiteController;

// Open the builder dashboard from the root URL.
Route::get('/', fn () => redirect()->route('business-projects.index'))->name('home');

// Business Project Routes

Route::get(
    '/business-projects',
    [BusinessProjectController::class, 'index']
)->name('business-projects.index');

Route::get(
    '/business-projects/create',
    [BusinessProjectController::class, 'create']
)->name('business-projects.create');

Route::post(
    '/business-projects',
    [BusinessProjectController::class, 'store']
)->name('business-projects.store');

Route::get(
    '/business-projects/{businessProject}',
    [BusinessProjectController::class, 'show']
)->name('business-projects.show');


// Business Source Upload Routes

Route::get(
    '/business-projects/{businessProject}/sources/create',
    [BusinessSourceController::class, 'create']
)->name('business-sources.create');

Route::post(
    '/business-projects/{businessProject}/sources',
    [BusinessSourceController::class, 'store']
)->name('business-sources.store');


// Business Fact Approval Routes

Route::patch(
    '/business-projects/{businessProject}/facts/{businessFact}/status',
    [BusinessFactController::class, 'updateStatus']
)->name('business-facts.status');


// Website Generation and Preview Routes

Route::post(
    '/business-projects/{businessProject}/websites/generate',
    [WebsiteController::class, 'generate']
)->name('websites.generate');

Route::get(
    '/business-projects/{businessProject}/websites/{generatedWebsite}/preview',
    [WebsiteController::class, 'preview']
)->name('websites.preview');
// Website Edit Routes

Route::get(
    '/business-projects/{businessProject}/websites/{generatedWebsite}/edit',
    [WebsiteController::class, 'edit']
)->name('websites.edit');

Route::put(
    '/business-projects/{businessProject}/websites/{generatedWebsite}',
    [WebsiteController::class, 'update']
)->name('websites.update');

// AI Section Regeneration

Route::post(
    '/business-projects/{businessProject}/websites/{generatedWebsite}/sections/regenerate',
    [WebsiteController::class, 'regenerateSection']
)->name('websites.sections.regenerate');

// Public website pages (only published website versions are accessible).
Route::get('/sites/{slug}', [WebsiteController::class, 'publicShow'])
    ->where('slug', '[A-Za-z0-9-]+')
    ->name('websites.public');

// Publish a generated website version.
Route::post(
    '/business-projects/{businessProject}/websites/{generatedWebsite}/publish',
    [WebsiteController::class, 'publish']
)->name('websites.publish');

// Serve only uploaded business image sources.
Route::get(
    '/business-projects/{businessProject}/sources/{businessSource}/image',
    [BusinessSourceController::class, 'image']
)->name('business-sources.image');
