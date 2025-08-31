<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EBillsController; 
use App\Http\Controllers\exerciseController;
use App\Http\Controllers\StudentController;

Route::get('/', function () { 
    return view('welcome');
});


Route::get('/ebills', [EBillsController::class, 'getbasebill']);

/*Route::get('/ebills', function(){
    $cusfname=('Angel Kate');
    $consumption=50;
    return "Gooday, $cusfname. 
    Your total consumption is: $consumption kWh.   ";
}); */


Route::get('/exercise', [exerciseController::class,'index']);

 
Route::get('/greet', function () { 
$name = request('name'); // Elsie 
$age = request('age');   // 25 
return "Hello $name, age $age"; 
});

Route::get('/user/{name}/{age}', function ($name, $age) { 
    return "Name: $name, Age: $age"; 
}); 

  Route::post('/user', function () { 
        $name = request('name'); // or request()->input('name') 
        $age = request('age'); 
        return compact( 'name', 'age'); 
});


//Route::get('/students', [StudentController::class, 'index']);
//Route::post('/students',[StudentController::class, 'store']);

//Route::get('slug/{name}', fn($name)=>Str::slug($name));