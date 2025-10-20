<?php

namespace App\Http\Controllers\Apis;

use App\Http\Controllers\Controller;
use App\Services\OcrService;
use Illuminate\Http\Request;



class OcrController extends Controller
{
    public $ocrService ;

    public function __construct(OcrService $ocrService) {
        $this->ocrService = $ocrService;
    }
    

public function getDataFromImage(Request $request){


     if ($request->hasFile('image')) {
            
            $data["image"]=$request->file('image');
        }



   return $this->ocrService->getDataFromImage($data);



}




}
