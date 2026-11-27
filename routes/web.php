<?php

use App\Http\Controllers\ProductController;

use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MemberController;

use App\Http\Controllers\CategoryController;

// Products
Route::resource('products', ProductController::class);

Route::get('/api/products', [ProductController::class, 'apiData'])
    ->name('products.api');

Route::get('/products/{id}/edit-data', [ProductController::class, 'editData'])
    ->name('products.editData');

// Users
Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');

Route::get('/users/api', [UserController::class, 'api'])
    ->name('users.api');

Route::post('/users', [UserController::class, 'store'])
    ->name('users.store');

Route::delete('/users/{id}', [UserController::class, 'destroy'])
    ->name('users.destroy');
    
    Route::get('/users/{id}/edit-data', [UserController::class, 'editData'])
    ->name('users.editData');

Route::put('/users/{id}', [UserController::class, 'update'])
    ->name('users.update');

Route::get('/users/{id}/pass', [UserController::class, 'pass'])
    ->name('users.pass');

Route::put('/users/{id}/change-password', [UserController::class, 'changePassword'])
    ->name('users.changePassword');

// Members
Route::get('members', [MemberController::class, 'index'])
    ->name('members.index');

Route::get('/members', [MemberController::class, 'index'])
    ->name('members.index');

Route::get('/members/api', [MemberController::class, 'api'])
    ->name('members.api');

Route::post('/members', [MemberController::class, 'store'])
    ->name('members.store');
    
Route::delete('/members/{id}', [MemberController::class, 'destroy'])
    ->name('members.destroy');

Route::get('/members/{id}/edit-data', [MemberController::class, 'editData'])
    ->name('members.editData');

Route::put('/members/{id}', [MemberController::class, 'update'])
    ->name('members.update');

// categories 
Route::get('/categories/api', [CategoryController::class, 'api'])
    ->name('categories.api');  
    
Route::get('/categories/{id}/edit-data', [CategoryController::class, 'editData'])
    ->name('categories.editData');

Route::resource('categories', CategoryController::class);

// Route::get('/', function () {
//     return view('index');
// });
