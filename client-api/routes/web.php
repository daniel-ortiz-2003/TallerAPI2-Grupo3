<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('auth.index'); 
});

Route::get('/index', function () {
    return view('index');
})->name('index');

Route::prefix('auth')->name('auth.')->group(function(){
    Route::get('/index', [AuthController::class,'index'])->name('index'); // vista de login
    Route::post('/login', [AuthController::class,'login'])->name('login');
    Route::get('/register', [AuthController::class,'create'])->name('register');
    Route::post('/register', [AuthController::class,'store'])->name('store');
    Route::get('/logout', [AuthController::class,'logout'])->name('logout');
});

Route::prefix('post')->group(function(){
    Route::get('/index', [PostsController::class, 'index'])->name('post.index');
    Route::get('/create', [PostsController::class, 'create'])->name('post.create');
    Route::post('/store', [PostsController::class, 'store'])->name('post.store');
    Route::get('/edit/{id}', [PostsController::class, 'edit'])->name('post.edit');
    Route::put('/update/{id}', [PostsController::class, 'update'])->name('post.update');
    Route::delete('/destroy/{id}', [PostsController::class, 'destroy'])->name('post.destroy');
    
    // Rutas adicionales para likes, dislikes y vistas

    Route::post('/posts/{id}/like', [PostsController::class, 'toggleLike'])->name('post.toggleLike');
    Route::post('/posts/{id}/dislike', [PostsController::class, 'toggleDislike'])->name('post.toggleDislike');

});
