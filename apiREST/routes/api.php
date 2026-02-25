<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

route::apiResource('/users',UserController::class);


// Route::get('/teste',function(){
// return response()->json([
//     'status' => 'api FUNCIONANdo'
// ]);

// }

// );