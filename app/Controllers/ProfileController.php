<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $userId = session()->get('user_id');

        return view('v_profile', [
            'title' => 'Profile',
            'user'  => $userId ? $userModel->find($userId) : null,
        ]);
    }
}
