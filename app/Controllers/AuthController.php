<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class AuthController extends BaseController
{
    public function __construct()
    {
        helper('form');
    }

    public function login()
    {
        if ($this->request->is('post')) {

            $rules = [
                'username' => [
                    'rules' => 'required|min_length[3]',
                    'errors' => [
                        'required' => 'Username wajib diisi.',
                        'min_length' => 'Username minimal 3 karakter.'
                    ]
                ],
                'password' => [
                    'rules' => 'required|min_length[6]',
                    'errors' => [
                        'required' => 'Password wajib diisi.',
                        'min_length' => 'Password minimal 6 karakter.'
                    ]
                ]
            ];

            if (! $this->validate($rules)) {

                return view('v_login', [
                    'title' => 'Login',
                    'validation' => $this->validator
                ]);
            }

            $username = trim($this->request->getPost('username'));
            $password = $this->request->getPost('password');

            $userModel = new UserModel();

            $user = $userModel
                        ->where('username', $username)
                        ->first();

            if (!$user) {

                session()->setFlashdata(
                    'failed',
                    'Username tidak ditemukan'
                );

                return redirect()->to(site_url('login'))->withInput();
            }
            
            if (!password_verify($password, $user['password'])) {

                session()->setFlashdata(
                    'failed',
                    'Password salah'
                );

                return redirect()->to(site_url('login'))->withInput();
            }

            session()->set([
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'email'      => $user['email'],
                'role'       => $user['role'],
                'login_time' => Time::now('Asia/Jakarta')->toDateTimeString(),
                'isLoggedIn' => true
            ]);

            return redirect()->to('/');
        }

        return view('v_login', [
            'title' => 'Login'
        ]);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}