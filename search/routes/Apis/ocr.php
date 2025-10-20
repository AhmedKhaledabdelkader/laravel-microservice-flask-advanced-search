<?php

use App\Http\Controllers\Apis\OcrController;


use Illuminate\Support\Facades\Route;



Route::post("/",[OcrController::class,'getDataFromImage'])->middleware(['validate.image']);