<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (session()->get('role') === 'admin') {
            return redirect()->to('/admin/dashboard');
        } else {
            return redirect()->to('/user/dashboard');
        }
    }

    public function admin()
    {
        return view('admin/dashboard');
    }

    public function user()
    {
        return view('user/dashboard');
    }
}
