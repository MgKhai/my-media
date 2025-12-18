<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;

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
    return view('welcome');
});

// profile
Route::get('/dashboard',[ProfileController::class,'index'])->name('admin#dashboard');
Route::post('/profile/update',[ProfileController::class,'profileUpdate'])->name('profile#update');
Route::get('/profile/change/password',[ProfileController::class,'changePasswordPage'])->name('profile#changePasswordPage');
Route::post('/profile/change/password',[ProfileController::class,'changePassword'])->name('profile#changePassword');


Route::prefix('admin')->group(function () {
    // list
    Route::get('/list',[ListController::class,'index'])->name('admin#listpage');
    Route::get('/list/delete/{id}',[ListController::class,'deleteAcc'])->name('admin#deleteAcc');
});

// category
Route::prefix('category')->group(function () {

    Route::get('/list',[CategoryController::class,'index'])->name('admin#categoryPage');
    Route::post('/create',[CategoryController::class,'categoryCreate'])->name('admin#categoryCreate');
    Route::get('/delete/{id}',[CategoryController::class,'categoryDelete'])->name('admin#categoryDelete');
    Route::get('/edit/{id}',[CategoryController::class,'categoryEditPage'])->name('admin#categoryEditPage');
    Route::post('/edit',[CategoryController::class,'categoryEdit'])->name('admin#categoryEdit');

});

// post
Route::prefix('post')->group(function () {

    Route::get('/list',[PostController::class,'index'])->name('admin#postPage');
    Route::post('/create',[PostController::class,'postCreate'])->name('admin#postCreate');
    Route::get('/delete/{id}',[PostController::class,'postDelete'])->name('admin#postDelete');
    Route::get('/edit/{id}',[PostController::class,'postEditPage'])->name('admin#postEditPage');
    Route::post('/edit',[PostController::class,'postEdit'])->name('admin#postEdit');
});

// trend post
Route::prefix('trend/post')->group(function () {

    Route::get('/list',[PostController::class,'trendPostPage'])->name('admin#trendPostPage');

});

