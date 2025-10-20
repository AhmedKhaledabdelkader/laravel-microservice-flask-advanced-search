<?php

use App\Http\Controllers\Apis\ProductController;

use Illuminate\Support\Facades\Route;



Route::post("/",[ProductController::class,'store'])->middleware(['validate.product']);

Route::get("/get",[ProductController::class,'index']);

Route::get("/",[ProductController::class,'search']);