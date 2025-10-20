<?php

namespace App\Services;

use App\Repositories\Eloquents\ProductRepository;
use Illuminate\Support\Facades\Http;
use Psr\Http\Message\ResponseInterface;

class ProductService
{
  
    public $productRepo ;

    public function __construct(ProductRepository $productRepo)
    {
        $this->productRepo=$productRepo ;
    }



public function store(array $data){


    if (isset($data["productImage"])&& $data["productImage"] instanceof \Illuminate\Http\UploadedFile) {
        
        $imagePath=$data["productImage"]->store("products","private");

    }

    
    $fullPath = storage_path("app/private/{$imagePath}");

        
        $response = Http::attach(
            'image', file_get_contents($fullPath), basename($fullPath)
        )->post('http://127.0.0.1:5000/ocr');

                // 3️⃣ Get OCR result
        $text = $response->json()['text'] ?? '';

    





    $product=$this->productRepo->create([

        "productName"=>$data["productName"],
        "productDescription"=>$data["productDescription"],
        "productPrice"=>$data["productPrice"],
        "productImage"=>$imagePath??null,
        "ocrImage"=>$text

    ]);


    return response()->json([

        "status"=>"success",
        "message"=>"product added to the system successfully",
        "product"=>$product


    ],201);



}


public function index(){


    $result=$this->productRepo->index();

    return response()->json([


        "message"=>"retrieving products successfully",
        "result"=>$result



    ],200);


}


public function searchProducts($data){

 echo $data["keyQuery"];

    $result=$this->productRepo->search($data["keyQuery"],$data["searchValue"]);

    

    return response()->json([

        "message"=>"retrieving searching products successfully",
        "result"=>$result


    ],200);


}







}
