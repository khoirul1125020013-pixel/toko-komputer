<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        $user = db_connect()->table('users')
            ->where('username', (string) $this->request->getPost('username'))
            ->get()->getRowArray();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->to('login')->with('error', 'Username atau password salah');
        }

        session()->regenerate();
        session()->set(['user_id' => $user['id'], 'nama' => $user['nama'], 'role' => $user['role']]);

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login');
    }
}
