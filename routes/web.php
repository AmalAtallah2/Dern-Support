<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserrController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\DB;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::resource('userrs', UserrController::class);
Route::resource('services', ServiceController::class);
Route::resource('categories', CategoryController::class);
Route::resource('requests', UserRequestController::class);


Route::post('/login', 'UserrController@login')->name('userrs.login');
Route::post('/register', 'UserrController@register')->name('userrs.register');
Route::post('/profile', 'UserrController@profile')->name('userrs.profile');
Route::post('/admin', 'UserrController@admin')->name('userrs.admin');
Route::post('/user', 'UserrController@user')->name('userrs.user');
Route::post('/viewUsers', 'UserrController@viewUsers')->name('userrs.viewUsers');
Route::post('/service', 'ServiceController@service')->name('services.service');
Route::post('/deleteService', 'ServiceController@deleteService')->name('services.deleteService');
Route::post('/editService', 'ServiceController@editService')->name('services.editService');
Route::post('/addService', 'ServiceController@addService')->name('services.addService');
Route::post('/data', 'UserrController@data')->name('userrs.data');
Route::post('/logout', 'UserrController@logout')->name('userrs.logout');
Route::post('/ask', 'UserrController@ask')->name('userrs.ask');
Route::delete('/delete', 'UserrController@delete')->name('userrs.delete');
Route::post('/request', 'UserRequestController@request')->name('requests.request');
Route::post('/viewService', 'ServiceController@viewService')->name('requests.viewService');
Route::post('/editt', 'ServiceController@editt')->name('requests.editt');
Route::post('/addCategory', 'ServiceController@addCategory')->name('services.addCategory');
Route::post('/category', 'CategoryController@category')->name('services.category');




Route::get('/', function () {
    return view('home');
});

Route::get('/register', function () {
    return view('userrs.register');
});

Route::get('/login', function () {
    $userrs = DB::table('userrs')->select('id', 'user_name', 'role', 'orders')->get();
    return view('userrs.login',compact('userrs'));
});

Route::get('/admin', function () {
    return view('userrs.admin');
});

Route::get('/data', function () {
    return view('home');
});

Route::get('/admin', function () {
    $userrs = DB::table('userrs')->select('user_name')->get();
    return view('userrs.admin',compact('userrs'));
});

Route::get('/ask', function () {
    $userrs = DB::table('userrs')->select('user_name')->get();
    return view('userrs.ask',compact('userrs'));
});

Route::get('/user', function () {
    $userrs = DB::table('userrs')->select('user_name')->get();
    return view('userrs.user',compact('userrs'));
});

Route::get('/profile', function () {
    $userrs = DB::table('userrs')->select('id', 'user_name', 'role', 'orders')->get();
    return view('userrs.profile',compact('userrs'));
});

Route::get('/logout', function () {
    $userrs = DB::table('userrs')->select('id')->get();
    return view('home', compact('userrs'));
});

Route::get('/addService', function () {
    return view('service.addService');
});

Route::get('/editService', function () {
    $services = DB::table('services')->select('service_id','service_type', 'service_description')->get();
    return view('service.editService', compact('services'));
});

Route::get('/edit', function () {
    $services = DB::table('services')->select('service_id','service_type', 'service_description')->get();
    return view('service.edit', compact('services'));
});

Route::get('/editpage', function () {
    $categories = DB::table('categories')->select('category_id', 'service_id','category_name','price')->get();
    return view('category.editpage', compact('categories'));
});

Route::get('/deleteService', function () {
    $services = DB::table('services')->select('service_id','service_type', 'service_description')->get();
    return view('service.deleteService', compact('services'));
});

Route::get('/request', function () {
    $categories = DB::table('categories')->select('category_id','category_name','price')->get();
    return view('requests.request', compact('categories'));
});

Route::get('/service', function () {
    $services = DB::table('services')->select('service_id','service_type', 'service_description')->get();
    return view('service.service', compact('services'));
});

Route::get('/category', function () {
    $categories = DB::table('categories')->select('category_id', 'service_id','category_name','price')->get();
    $services = DB::table('services')->select('service_id','service_type', 'service_description')->get();
    return view('category.category', compact('services'), compact('categories'));
});

Route::get('/addCategory', function () {
    $categories = DB::table('categories')->select('category_id', 'service_id','category_name','price')->get();
    $services = DB::table('services')->select('service_id','service_type')->get();
    return view('category.addCategory', compact('services'), compact('categories'));
});

Route::get('/deleteCategory', function () {
    $categories = DB::table('categories')->select('category_id', 'service_id','category_name','price')->get();
    return view('category.deleteCategory', compact('categories'));
});

Route::get('/viewUsers', function () {
    $userrs = DB::table('userrs')->select('id', 'user_name', 'role', 'orders')->get();
    return view('userrs.viewUsers', compact('userrs'));
});

Route::get('/viewService', function () {
    $services = DB::table('services')->select('service_id','service_type', 'service_description')->get();
    return view('service.viewService', compact('services'));
});


