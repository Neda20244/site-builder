<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublishController;


Route::post('/posts', [PublishController::class, 'store']);
Route::get('/posts/by-job/{job_id}', [PublishController::class, 'getByJobId']);
Route::get('/nearby-businesses/by-job/{job_id}',[PublishController::class,'nearbyBusinessesByJobId']);
Route::post('/nearby-businesses', [PublishController::class, 'nearbyBusinesses']);
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
