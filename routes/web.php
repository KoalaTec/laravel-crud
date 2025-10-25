<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\infocontroller;
use App\Http\Controllers\addcontroller;
use App\Http\Controllers\bankcontroller;
use App\Http\Controllers\owercontroller;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\firstcontroller;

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
Route::controller(firstcontroller::class)->group(function(){
 Route::get('/info/first', 'first')->name('first');
 Route::post('/info/add', 'first_add')->name('first.add');
 Route::get('/info/all', 'first_all')->name('first.all');   
 Route::get('/info/edit/{id}', 'first_edit')->name('first.edit');  
});

Route::controller(homecontroller::class)->group(function(){
    Route::get('/homes', 'home')->name('home');
    Route::post('/home/input', 'home_input')->name('home.input');
});


Route::get('/ower',[owercontroller::class, 'owner_view']);
Route::post('/ower/add',[owercontroller::class, 'owner_add'])->name('ower.add');
Route::get('/ower/all',[owercontroller::class, 'owner_get'])->name('ower.get');
Route::get('/ower/edit/{id}', [owercontroller::class, 'ower_edit'])->name('ower.edit');
Route::post('/ower/update/{id}', [owercontroller::class, 'ower_update'])->name('owner.update');
Route::get('/ower/delete/{id}', [owercontroller::class, 'ower_delete'])->name('ower.delete');


Route::get('/enter', [infocontroller::class, 'register'])->name('register');
Route::post('/register/now', [infocontroller::class, 'put'])->name('put');
Route::get('/put', [infocontroller::class, 'all'])->name('all');
Route::get('/edit/{id}', [infocontroller::class, 'edit'])->name('edit');
Route::post('/update/{id}', [infocontroller::class, 'update'])->name('update');
Route::get('/delete/{id}', [infocontroller::class, 'delete'])->name('delete');

Route::controller(addcontroller::class)->group(function(){
    Route::get('/add', 'add')->name('add');
    Route::post('/add/post', 'add_post')->name('add-post');
    Route::get('/add/get', 'add_get')->name('add-get');
});

Route::controller(bankcontroller::class)->group(function(){
    Route::get('/bank', 'bank')->name('bank');
    Route::post('/bank/add', 'bank_add')->name('bank-add');
    Route::get('/bank/depo', 'deposit')->name('depo');
    Route::post('/bank/add/depoit/now', 'bank_deposit')->name('bank-deposit-now');
});


Route::get('/', function () {
    return view('welcome');
});


