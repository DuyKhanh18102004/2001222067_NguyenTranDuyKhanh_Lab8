<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/products', [ProductController::class, 'index']);
Route::get('/students', [StudentController::class, 'index']);
Route::get('/profiles', [ProfileController::class, 'index']);

Route::resource('products', ProductController::class);


Route::get('/queries/products/expensive', [QueryController::class, 'expensiveProducts']);
Route::get('/queries/categories/count', [QueryController::class, 'categoryWithProductCount']);
Route::get('/queries/students/course-count', [QueryController::class, 'studentsWithCourseCount']);
