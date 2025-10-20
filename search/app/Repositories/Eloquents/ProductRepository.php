<?php

namespace App\Repositories\Eloquents;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{

    public function create(array $data)
    {
        return Product::create($data) ;
    }

    public function index()
    {
        return Product::all() ;
    }

    public function search($keyQuery,$searchValue)
    {

       return Product::where($keyQuery, 'like', "%{$searchValue}%")->get();

    }

    public function searchFullText($searchValue)
    {
       return Product::whereFullText('ocrImage', $searchValue)->get();

    }

}
