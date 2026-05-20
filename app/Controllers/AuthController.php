<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class AuthController extends BaseController
{
    public function __construct()
    {
        helper('form');
    }

    public function login()
    {
        if ($this->request->getPost()) {
            $username = trim((string) $this->request->getPost('username'));
            $password = (string) $this->request->getPost('password');

            $user = db_connect()
                ->table('user')
                ->where('username', $username)
                ->get()
                ->getRowArray();

            if (! $user) {
                session()->setFlashdata('failed', 'Username Tidak Ditemukan');
                return redirect()->to(site_url('login'));
            }

            if (! password_verify($password, $user['password'])) {
                session()->setFlashdata('failed', 'Username & Password Salah');
                return redirect()->to(site_url('login'));
            }

            session()->set([
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'role'       => $user['role'],
                'email'      => $user['email'],
                'login_time' => Time::now('Asia/Jakarta')->toDateTimeString(),
                'isLoggedIn' => true,
            ]);

            return redirect()->to(site_url('/'));
        }

        return view('v_login', [
            'title' => 'Login',
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }
}
