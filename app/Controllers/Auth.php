<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url', 'session']);
    }

    public function index()
    {
        if (session()->get('isLoggedIn')) {
            $role = session()->get('role');
            if ($role === 'admin') {
                return redirect()->to(base_url('admin'));
            } else {
                return redirect()->to(base_url('dashboard'));
            }
        }
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('username', $username)->first();

        if ($user) {
            $pass = $user['password'];
            if (password_verify($password, $pass)) {
                $ses_data = [
                    'id'        => $user['id'],
                    'name'      => $user['name'],
                    'username'  => $user['username'],
                    'role'      => $user['role'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);

                if ($user['role'] === 'admin') {
                    return redirect()->to(base_url('admin'));
                } else {
                    return redirect()->to(base_url('dashboard'));
                }
            } else {
                $session->setFlashdata('error', 'Username atau password salah.');
                return redirect()->to(base_url('auth'));
            }
        } else {
            $session->setFlashdata('error', 'Username atau password salah.');
            return redirect()->to(base_url('auth'));
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url('auth'));
    }
}