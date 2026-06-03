<?php

namespace App\Controllers;

use App\Models\UserModel;

class Home extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        return view('v_home', [
            'title' => 'Home',
            'users' => $userModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }
}
