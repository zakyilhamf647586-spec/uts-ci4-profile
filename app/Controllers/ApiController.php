<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TransactionModel;

class ApiController extends BaseController
{
    public function products()
    {
        $model = new ProductModel();

        return $this->response->setJSON(
            $model->findAll()
        );
    }

    public function transactions()
    {
        $model = new TransactionModel();

        return $this->response->setJSON(
            $model->findAll()
        );
    }
}