<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;


Route::post('/auth/signup', [UserController::class, 'signup']);
Route::post('/auth/login', [UserController::class, 'login']);

//cette route permet de recuperer les infos du user authentifié
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('test', function () {
    echo 'test';
});

Route::get('/posts', [PostController::class, 'index']);

Route::group(['middleware'=> 'auth:sanctum'], function () {
    Route::post('/posts',[PostController::class,'poster']);
    Route::post('/posts/{post_id}/likes',[PostController::class,'likes']);
    Route::post('/posts/{post_id}/comments',[PostController::class,'comments']);
    Route::get('/posts/{post_id}/comments',[PostController::class,'getComment']);
    Route::delete('/posts/{post_id}',[PostController::class,'deletePost']);
    Route::get('/search',[PostController::class,'searchPosts']);
});