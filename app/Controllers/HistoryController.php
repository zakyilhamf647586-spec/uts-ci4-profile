<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class HistoryController extends BaseController
{
    public function index()
    {
        $transactionModel = new TransactionModel();

        $data = [
            'title' => 'History',
            'transaksi' => $transactionModel->findAll()
        ];

        return view('v_history', $data);
    }
}