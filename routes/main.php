<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TestController;

//use App\Http\Controllers\User\PostController;

//use App\Http\Controllers\Admin\PostController;

use App\Http\Controllers\Posts\CommentController;

use App\Http\Controllers\RegisterController;

Use App\Http\Controllers\LoginController;

use App\Http\Controllers\BlogController;

//use App\Http\Middleware\LogMiddleware;

/*
Route::get('/', function () {
    return view('welcome');
});
*/



Route::view('/', 'home.index')->name('home');


Route::redirect('/home', '/')->name('home.redirect');




//Route::get('/test', TestController::class)->name('test')->middleware('token:secret');

Route::get('/test', TestController::class)->name('test');



Route::middleware('guest')->group(function(){
	
	Route::get('register', [RegisterController::class, 'index'])->name('register');

	Route::post('register', [RegisterController::class, 'store'])->name('register.store');


	Route::get('login', [LoginController::class, 'index'])->name('login');         //->withoutMiddleware('guest');

	Route::post('login', [LoginController::class, 'store'])->name('login.store');
	
});

//Route::get('login/{user}/confirmation', [LoginController::class, 'confirmation'])->name('login.confirmation');

//Route::post('login/{user}/confirm', [LoginController::class, 'confirm'])->name('login.confirm');


Route::get('blog', [BlogController::class, 'index'])->name('blog');

Route::get('blog/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::post('blog/{post}/like', [BlogController::class, 'like'])->name('blog.like');


Route::resource('posts/{post}/comments', CommentController::class)->only([

	'index', 'show',

]);




//user
/*
Route::prefix('user')->group(function () {
	
	Route::get('posts', [PostController::class, 'index'])->name('user.posts.index');

	Route::get('posts/create', [PostController::class, 'create'])->name('user.posts.create');

	Route::post('posts', [PostController::class, 'store'])->name('user.posts.store');

	Route::get('posts/{post}', [PostController::class, 'show'])->name('user.posts.show');

	Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('user.posts.edit');

	Route::put('posts/{post}', [PostController::class, 'update'])->name('user.posts.update');

	Route::delete('posts/{post}', [PostController::class, 'delete'])->name('user.posts.delete');

	Route::put('posts/{post}/like', [PostController::class, 'like'])->name('user.posts.like');
	
});
*/

/*
Route::get('posts', [PostController::class, 'index'])->name('posts.index');

Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');

Route::post('posts', [PostController::class, 'store'])->name('posts.store');

Route::get('posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');

Route::put('posts/{post}', [PostController::class, 'update'])->name('posts.update');

Route::delete('posts/{post}', [PostController::class, 'delete'])->name('posts.delete');

Route::put('posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
*/

//admin
/*
Route::prefix('admin')->group(function (){
	
	Route::get('posts', [PostController::class, 'index'])->name('admin.posts.index');

	Route::get('posts/create', [PostController::class, 'create'])->name('admin.posts.create');

	Route::post('posts', [PostController::class, 'store'])->name('admin.posts.store');

	Route::get('posts/{post}', [PostController::class, 'show'])->name('admin.posts.show');

	Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('admin.posts.edit');

	Route::put('posts/{post}', [PostController::class, 'update'])->name('admin.posts.update');

	Route::delete('posts/{post}', [PostController::class, 'delete'])->name('admin.posts.delete');

	Route::put('posts/{post}/like', [PostController::class, 'like'])->name('admin.posts.like');
});
*/

/*
Route::resource('posts/{post}/comments', CommentController::class)->only([

	'index', 'show',

]);
*/






//Route::resource('posts', PostController::class);
// v samom nizy
/*
Route::fallback(function () {	
	return 'Fallback';
});
*/