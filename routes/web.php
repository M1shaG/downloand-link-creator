<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileUploadController;

Route::get('/', function () {
    return view('upload');
});

Route::controller(FileUploadController::class)->group(function () {
    Route::post('/upload', 'upload')->name('upload');
    Route::get('/download/{filename}', 'download')
        ->name('file.download');
});