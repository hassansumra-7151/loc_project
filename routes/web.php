<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\HomeController;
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

Route::get('/call', function () {
    return  "basic route call";
});
Route::view('/home', 'home');
Route::view('/home', 'home', ['name' => 'Taylor']);
//routing perameter;
Route::get('/user/{id}', function ($id) {
    return 'User '.$id;
});
Route::get('/post/{post}/comments/{comment}', function (string $postId, string $commentId) {
    return view('comments',['pid'=>$postId,'cid'=>$commentId]);
    // return "your post :".$postId .'<br>'. "your comments :". $commentId;
});
///optional perameter;
Route::get('/users/{name?}', function (string $name = null) {
    return "optional page".$name;
});
Route::get('/seen/{id?}', function (string $name = 'John') {
    return "Welcome ".$name;
})->whereIn('id',['song','movie','painting']);
Route::get('run/{id?}', function (string $name = 'John') {
    return "Welcome ".$name;
})->where('id','[0-9]+');
//named route
Route::get('/home', function () {
    return view('home');
});
Route::get('/postdata', function () {
    return view('post');
})->name('mypost');
Route::get('/test', function () {
    return view('about',['name'=>'hassan','phone'=>30203443]);
});
Route::redirect('/about','test');
////call controller function
Route::get('list',[TestController::class,'addList']);
Route::get('add',[TestController::class,'addProduct']);
Route::get('update',[TestController::class,'update']);
///group route controller;
Route::controller(TestController::class)->group(function () {
    Route::get('khan/{id}', 'addList')->whereAlphaNumeric('id');
    Route::get('bro', 'addProduct');
    Route::get('help', 'update');
});


Route::view('login','user');
Route::delete('call',[TestController::class,'get']);
Route::resource('web',HomeController::class);
Route::get('userData',[HomeController::class,'show'])->name('hit');
Route::get('show',[TestController::class,'data']);
Route::get('product',[TestController::class,'product']);

Route::get('title', function () {
    return view('title');
});

