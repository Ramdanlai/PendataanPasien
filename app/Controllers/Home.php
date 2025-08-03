<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $role = session()->get('role');

        if (!$role) {
            return redirect()->to(base_url('auth'));
        }

        if ($role === 'admin') {
            return redirect()->to(base_url('admin'));
        } else {
            return redirect()->to(base_url('dashboard'));
        }
    }
}