<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EBillsController; 
use App\Http\Controllers\exerciseController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ebills', [EBillsController::class, 'getbasebill']);


Route::get('/exercise', [exerciseController::class,'index']);

 
Route::get('/greet', function () { 
$name = request('name'); // Elsie 
$age = request('age');   // 25 
return "Hello $name, age $age"; 
});

Route::get('/user/{name}/{age}', function ($name, $age) { 
    return "Name: $name, Age: $age"; 
}); 