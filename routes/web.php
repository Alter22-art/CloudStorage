<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BucketController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\SearchController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

// Bucket Management
Route::get('/buckets', [BucketController::class, 'index'])
    ->name('buckets.index');

Route::post('/buckets', [BucketController::class, 'store'])
    ->name('buckets.store');

Route::put('/buckets/{bucket}', [BucketController::class, 'update'])
    ->name('buckets.update');

Route::delete('/buckets/{bucket}', [BucketController::class, 'destroy'])
    ->name('buckets.destroy');

Route::get('/buckets/{bucket}', [BucketController::class, 'show'])
    ->name('buckets.show');

Route::get('/buckets/{bucket}/folders/{folder}',
    [BucketController::class, 'showFolder'])
    ->name('folders.show');

// Folder Management
Route::post('/buckets/{bucket}/folders', [FolderController::class, 'store'])
    ->name('folders.store');

Route::put('/folders/{folder}', [FolderController::class, 'update'])
    ->name('folders.update');

Route::delete('/folders/{folder}', [FolderController::class, 'destroy'])
    ->name('folders.destroy');

// File Management
Route::post('/buckets/{bucket}/files', [FileController::class, 'store'])
    ->name('files.store');

Route::put('/files/{file}/rename', [FileController::class, 'rename'])
    ->name('files.rename');

Route::get('/files/{file}/download', [FileController::class, 'download'])
    ->name('files.download');

Route::delete('/files/{file}', [FileController::class, 'destroy'])
    ->name('files.destroy');

Route::get('/search', [SearchController::class, 'index'])
    ->name('search.index');