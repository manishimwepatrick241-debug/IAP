<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Models\Post;
Route::get('/', function () {
   $posts= post:: where('user_id',auth()->id())->latest()->get();
    return view('home',[
        'posts'=>$posts
    ]);
});
Route::post('register',[UserController::class,'register']);
Route::post('/logout',[UserController::class,'logout']); 
Route::post('/login',[UserController::class,'login']); 

// PostController

Route::post('/posts', [PostController::class, 'createpost']);
