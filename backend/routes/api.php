<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\VideoPostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])->name('user.register');
Route::post('/login', [AuthController::class, 'login'])->name('user.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/comment', CommentController::class)->except('index');
});

Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');
Route::get('/videopost/{videoPost}', [VideoPostController::class, 'show'])->name('videopost.show');
