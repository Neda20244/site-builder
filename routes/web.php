<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublishController;
use App\Http\Controllers\PdfController;
// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/posts', [PublishController::class, 'index']);
Route::get('/posts/{id}', [PublishController::class, 'show']);

Route::post('/newsletter/generate', [PdfController::class, 'generateNewsletter']);
Route::get('/newsletter/unsubscribe/{token}', [PdfController::class, 'unsubscribe'])->name('newsletter.unsubscribe');