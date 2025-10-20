<?php

namespace App\Repositories\Contracts;

interface ProductRepositoryInterface
{
    
    public function create(array $data) ;

    public function index();

    public function search($keyQuery,$searchValue);

    public function searchFullText($searchValue);


}
