<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class TransaksiController extends BaseController
{
    protected $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        return view('v_keranjang');
    }

    public function history()
    {
        $data = [
            'title' => 'History Transaksi',
            'transaksi' => $this->transactionModel->findAll()
        ];

        return view('v_history', $data);
    }
}