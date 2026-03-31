<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        // kalau sudah login, jangan balik ke login
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        return view('auth/login'); // sesuaikan nama view kamu
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // demo login
        if ($username === 'admin' && $password === 'admin123') {
            session()->set([
                'isLoggedIn' => true,
                'username'   => $username,
            ]);

            return redirect()->to(base_url('/'));
        }

        session()->setFlashdata('error', 'Username / Password salah');
        return redirect()->to(base_url('login'))->withInput();
    }

    public function logout()
    {
        session()->destroy(); // ini yang memastikan habis logout tidak bisa akses modul
        return redirect()->to(base_url('login'));
    }
}