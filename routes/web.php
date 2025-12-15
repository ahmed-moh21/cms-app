<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/about', function () {
    return view('layouts.about');
})->name('about');


 Route::get('/post/{id}', [PostController::class, 'userPost'])->name('posts.userpost');

Route::get('/posts/user', [PostController::class, 'showAll'])->name('posts.user');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/upload-image', [PostController::class, 'uploadImage'])->name('upload.image');
    //admin route
    Route::get('/admin/create/user', [UserController::class, 'addUser'])->name('create.user');
    Route::post('/admin/store/user', [UserController::class, 'store'])->name('store.user');
    Route::get('/admin/create/posts', [UserController::class, 'create'])->name('create.posts');
    Route::get('/admin/get/user', [UserController::class, 'getUsers'])->name('all.user');
    Route::delete('/admin/delete/user/{id}', [UserController::class, 'deleteUsers'])->name('user.delete');

    //posts route
    Route::resource('posts', PostController::class);
   
    Route::get('/posts/edit/{id}', [PostController::class, 'edit'])->name('posts.edit');
    Route::post('/posts/update/{id}', [PostController::class, 'update'])->name('post.update');
    Route::delete('/posts/delete/{id}', [PostController::class, 'destroy'])->name('post.delete');
    Route::get('/posts/user/created/{id}', [PostController::class, 'postCreated'])->name('post.usercreate');

});

require __DIR__.'/auth.php';
