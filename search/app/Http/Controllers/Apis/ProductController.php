<?php

namespace App\Http\Controllers\Apis;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\Request;


class ProductController extends Controller
{

    public $productService ;


    public function __construct(ProductService $productService) {
        
        $this->productService=$productService ;


    }

    public function store(Request $request){


        $data=$request->all() ;

        if ($request->hasFile('productImage')) {
            
            $data["productImage"]=$request->file('productImage');
        }

        return $this->productService->store($data);


    }


    public function index(Request $request){


        return $this->productService->index() ;


    }


    public function search(Request $request){


        $data["keyQuery"]=$request->query("key");
        $data["searchValue"]=$request->query("value");



    return $this->productService->searchProducts($data);


    }

    
}
