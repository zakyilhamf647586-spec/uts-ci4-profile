<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProdukController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();

        return view('v_produk', [
            'title'    => 'Produk',
            'products'  => $productModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }
}
