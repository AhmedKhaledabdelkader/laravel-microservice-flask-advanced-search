<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OcrService
{


    public function getDataFromImage(array $data){


  if (isset($data["image"])&& $data["image"] instanceof \Illuminate\Http\UploadedFile) {
        
        $imagePath=$data["image"]->store("OCR","private");

    }

    $fullPath = storage_path("app/private/{$imagePath}");

        
        $response = Http::attach(
            'image', file_get_contents($fullPath), basename($fullPath)
        )->post('http://127.0.0.1:5000/ocr');

                // 3️⃣ Get OCR result
        $text = $response->json()['text'] ?? '';

         return response()->json([
            'message' => 'File processed successfully',
            'ocr_text' => $text
        ],200);




    }



}
