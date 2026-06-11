<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    protected ProductModel $productModel;

    public function __construct()
    {
        helper(['number', 'form']);
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        return view('v_home', [
            'title'    => 'Home',
            'products' => $this->productModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }
}
