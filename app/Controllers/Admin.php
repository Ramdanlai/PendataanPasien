<?php

namespace App\Controllers;

use App\Models\PasienModel;
use App\Models\UserModel;
use App\Models\VisitModel;

class Admin extends BaseController
{
    public function index()
    {
        $pasienModel = new PasienModel();
        $userModel = new UserModel();
        $visitModel = new VisitModel();

        $data['totalPasien'] = $pasienModel->countAll();
        $data['totalKunjungan'] = $visitModel->countAll();
        $data['totalUser'] = $userModel->countAll();
        $data['totalPasienBpjs'] = $pasienModel->where('is_bpjs', 1)->countAllResults();

        $data['title'] = 'Dashboard Admin';
        
        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('admin/dashboard')
            . view('layouts/footer');
    }

    public function users()
    {
        $userModel = new UserModel();
        $data['title'] = 'Manajemen User';
        $data['users'] = $userModel->findAll();
        $data['validation'] = \Config\Services::validation();

        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('admin/user_management')
            . view('layouts/footer');
    }

    public function saveUser()
    {
        $userModel = new UserModel();

        $rules = [
            'name'     => 'required|max_length[100]',
            'username' => 'required|is_unique[users.username]',
            'password' => 'required|min_length[8]',
            'role'     => 'required|in_list[admin,user]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        $userData = [
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
            'role'     => $this->request->getPost('role'),
        ];
        
        $userModel->insert($userData);
        session()->setFlashdata('success', 'User berhasil ditambahkan.');

        return redirect()->to(base_url('admin/manajemen-user'));
    }

    public function editUser($id)
    {
        $userModel = new UserModel();
        $data['user'] = $userModel->find($id);

        if (!$data['user']) {
            return redirect()->to(base_url('admin/manajemen-user'))->with('error', 'User tidak ditemukan.');
        }

        $data['title'] = 'Edit User';
        $data['validation'] = \Config\Services::validation();

        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('admin/edit_user')
            . view('layouts/footer');
    }

    public function updateUser()
    {
        $userModel = new UserModel();
        $id = $this->request->getPost('id');

        $rules = [
            'name'     => 'required|max_length[100]',
            'username' => "required|is_unique[users.username,id,{$id}]",
            'role'     => 'required|in_list[admin,user]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }
        
        $userData = [
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'role'     => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $userData);
        session()->setFlashdata('success', 'User berhasil diperbarui.');

        return redirect()->to(base_url('admin/manajemen-user'));
    }

    public function deleteUser($id)
    {
        $userModel = new UserModel();
        
        if ($id == session()->get('id')) {
            session()->setFlashdata('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
            return redirect()->to(base_url('admin/manajemen-user'));
        }

        $userModel->delete($id);
        session()->setFlashdata('success', 'User berhasil dihapus.');

        return redirect()->to(base_url('admin/manajemen-user'));
    }

    public function reports()
    {
        $pasienModel = new PasienModel();
        $visitModel = new VisitModel();
        
        $data['title'] = 'Laporan Sistem';
        
        $monthlyVisits = $visitModel->builder()
                                   ->select("COUNT(id) as total, MONTH(created_at) as month")
                                   ->where("YEAR(created_at)", date('Y'))
                                   ->groupBy("MONTH(created_at)")
                                   ->get()
                                   ->getResultArray();
        
        $chartData = array_fill(0, 12, 0);
        foreach ($monthlyVisits as $visit) {
            $chartData[$visit['month'] - 1] = $visit['total'];
        }
        
        $data['monthlyVisits'] = $chartData;
        
        $data['totalPatients'] = $pasienModel->countAll();
        $data['totalVisits'] = $visitModel->countAll();

        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('admin/reports')
            . view('layouts/footer');
    }
}