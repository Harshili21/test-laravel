<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/login', function () {
    return view('login');
});


Route::get('/register', function () {
    return view(view: 'register');
});

Route::post('/register',[UserController::class,'sdata']);                                           
Route::get('/menu',[UserController::class,'get_menu']);

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/services', function () {
    return view('services');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::post('/submitdata', [UserController::class,'sdata']);

Route::post('/lgadmin',[UserController::class,'lgadmin']);

Route::get('/loginout',[UserController::class,'logout']);

Route::get('/user_view',[UserController::class,'user_view']);

Route::get('/add_product',function () {
    return view('add_product');
});


Route::post('/pro_submit',[UserController::class,'add_product']);

Route::get('/addcart/{p_id}',[UserController::class,'addcart'])->name('user.addcart');

Route::get('/view_cart',[UserController::class,'view_cart']);

Route::get('/removecart/{cart_id}',[UserController::class,'removecart'])->name('user2.removecart');

Route::get('/plusqty/{cid}/{quantity}',[UserController::class,'plusqty'])->name('user.plusqty');

Route::get('/minqty/{cid}/{quantity}',[UserController::class,'minqty'])->name('user.minqty');

Route::get('/finalorder',[UserController::class,'finalorder']);

Route ::get('/callback',[UserController::class,'callback'])->name('user.callback');

Route::get('/forgotpassword', function () {
    return view('forgotpassword');
});

Route::post('/forgotpass',[userController::class,'forgotpass']);

Route::match(['get','post'],'/botman',[UserController::class,'handle']);


