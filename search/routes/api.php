<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;






Route::prefix('products')->group(base_path('routes/apis/product.php'));

Route::prefix('media')->group(base_path('routes/apis/media.php'));

Route::prefix('ocr')->group(base_path('routes/apis/ocr.php'));