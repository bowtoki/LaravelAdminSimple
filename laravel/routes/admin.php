<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DomainController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoController;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('index');
    Route::resource('users', UserController::class);

    Route::resource('videos', VideoController::class)->whereNumber('video');
    Route::post('videos/bulk-delete', [VideoController::class, 'bulkDelete'])->name('videos.bulkDelete');

    Route::resource('categories', CategoryController::class)->whereNumber('category');
    Route::post('categories/bulk-delete', [CategoryController::class, 'bulkDelete'])->name('categories.bulkDelete');
    Route::get('categories/check-child', [CategoryController::class, 'checkChild'])->name('categories.checkChild');
    Route::post('categories/{category}/change-status', [CategoryController::class, 'changeStatus'])->name('categories.changeStatus');

    Route::resource('domains', DomainController::class);
    Route::post('domains/{domain}/change-status', [DomainController::class, 'changeStatus'])->name('domain.changeStaus');
    Route::post('domains/bulk-delete', [DomainController::class, 'bulkDelete'])->name('domains.bulkDelete');

    Route::resource('tags', TagController::class);
    Route::post('tags/{tag}/change-status', [TagController::class, 'changeStatus'])->name('tag.changeStaus');
    Route::post('tags/bulk-delete', [TagController::class, 'bulkDelete'])->name('tags.bulkDelete');
});
