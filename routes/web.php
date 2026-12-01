<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\ReferenceController;
use App\Http\Controllers\Admin\RegistrationApprovalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkController;
use App\Http\Controllers\Admin\WorkflowController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\RepositoryController;
use App\Http\Controllers\SessionSecurityController;
use App\Http\Controllers\WorkCoverController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class)->name('health');
Route::get('/', [RepositoryController::class, 'home'])->name('home');
Route::get('/lookups/{entity}', LookupController::class)->middleware('throttle:120,1,lookups')->name('lookups');
Route::get('/search', [RepositoryController::class, 'search'])->middleware('throttle:90,1,search')->name('repository.search');
Route::get('/karya/{type}/{id}', [RepositoryController::class, 'show'])->whereIn('type', ['publikasi', 'buku', 'hki'])->whereNumber('id')->name('repository.show');
Route::get('/dosen', [RepositoryController::class, 'lecturers'])->name('repository.lecturers');
Route::get('/dosen/{dosen}', [RepositoryController::class, 'lecturer'])->name('repository.lecturer');
Route::get('/penulis/{penulis}', [RepositoryController::class, 'author'])->name('repository.author');
Route::get('/jurnal/{jurnal}', [RepositoryController::class, 'journal'])->name('repository.journal');
Route::get('/sampul/{type}/{id}', [WorkCoverController::class, 'show'])->whereIn('type', ['publikasi', 'buku', 'hki'])->whereNumber('id')->name('works.cover.show');
Route::get('/profile/photo', [ProfilePhotoController::class, 'show'])->middleware(['auth', 'active', 'throttle:120,1,profile-photo'])->name('profile.photo.show');
Route::get('/dokumen/{document}/download', [DocumentController::class, 'download'])->middleware('throttle:30,1,document-download')->name('documents.download');
Route::middleware(array_filter(['auth', 'active', 'throttle:mutations', config('repository.require_verified_email') ? 'verified' : null]))->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/revoke-other-sessions', SessionSecurityController::class)->middleware('throttle:6,1,revoke-sessions')->name('profile.sessions.revoke');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfilePhotoController::class, 'store'])->name('profile.photo.store');
    Route::delete('/profile/photo', [ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::prefix('karya/{type}')->whereIn('type', ['publikasi', 'buku', 'hki'])->name('works.')->group(function () {
            Route::get('/', [WorkController::class, 'index'])->name('index');
            Route::get('/create', [WorkController::class, 'create'])->name('create');
            Route::post('/', [WorkController::class, 'store'])->name('store');
            Route::get('/{id}', [WorkController::class, 'show'])->whereNumber('id')->name('show');
            Route::get('/{id}/status', [WorkController::class, 'status'])->middleware('throttle:12,1,work-status')->whereNumber('id')->name('status');
            Route::get('/{id}/edit', [WorkController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [WorkController::class, 'update'])->whereNumber('id')->name('update');
            Route::post('/{id}/workflow', [WorkflowController::class, 'store'])->middleware('throttle:20,1,workflow')->whereNumber('id')->name('workflow');
            Route::post('/{id}/documents', [DocumentController::class, 'store'])->middleware('throttle:20,1,document-upload')->whereNumber('id')->name('documents');
            Route::post('/{id}/cover', [WorkCoverController::class, 'store'])->middleware('throttle:20,1,cover-upload')->whereNumber('id')->name('cover.store');
            Route::delete('/{id}/cover', [WorkCoverController::class, 'destroy'])->whereNumber('id')->name('cover.destroy');
        });
        Route::post('/documents/{document}/replace', [DocumentController::class, 'replace'])->middleware('throttle:20,1,document-upload')->name('documents.replace');
        Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
        Route::patch('/documents/{document}/visibility', [DocumentController::class, 'visibility'])->name('documents.visibility');
        Route::get('/document-versions/{version}', [DocumentController::class, 'version'])->name('documents.version');
        Route::middleware('can:manage-reference')->group(function () {
            Route::prefix('master/{entity}')->name('reference.')->group(function () {
                Route::get('/', [ReferenceController::class, 'index'])->name('index');
                Route::get('/create', [ReferenceController::class, 'create'])->name('create');
                Route::post('/', [ReferenceController::class, 'store'])->name('store');
                Route::get('/{id}/status', [ReferenceController::class, 'status'])->middleware('throttle:12,1,reference-status')->whereNumber('id')->name('status');
                Route::get('/{id}/edit', [ReferenceController::class, 'edit'])->whereNumber('id')->name('edit');
                Route::put('/{id}', [ReferenceController::class, 'update'])->whereNumber('id')->name('update');
                Route::delete('/{id}', [ReferenceController::class, 'destroy'])->whereNumber('id')->name('destroy');
                Route::post('/{id}/review', [ReferenceController::class, 'review'])->whereNumber('id')->name('review');
            });
            Route::get('/import', [ImportController::class, 'index'])->name('import.index');
            Route::get('/import/template/{type}', [ImportController::class, 'template'])->name('import.template');
            Route::post('/import/preview', [ImportController::class, 'preview'])->middleware('throttle:10,1,import-preview')->name('import.preview');
            Route::get('/import/{batch}', [ImportController::class, 'show'])->name('import.show');
            Route::post('/import/{batch}/commit', [ImportController::class, 'commit'])->name('import.commit');
        });
        Route::middleware(['can:manage-users', 'password.confirm'])->prefix('registrations')->name('registrations.')->group(function () {
            Route::get('/', [RegistrationApprovalController::class, 'index'])->name('index');
            Route::get('/{registration}', [RegistrationApprovalController::class, 'show'])->name('show');
            Route::post('/{registration}/approve', [RegistrationApprovalController::class, 'approve'])->name('approve')->middleware(['throttle:20,1,registration-review', 'fresh-password']);
            Route::post('/{registration}/reject', [RegistrationApprovalController::class, 'reject'])->name('reject')->middleware(['throttle:20,1,registration-review', 'fresh-password']);
        });
        Route::resource('users', UserController::class)->except(['show', 'destroy'])->middleware(['can:manage-users', 'password.confirm', 'fresh-password']);
    });
});
require __DIR__.'/auth.php';
