<?php

namespace App\Controllers;

use App\Models\PasienModel;
use App\Models\VisitModel;
use Dompdf\Dompdf;

class Dashboard extends BaseController
{
    // Method untuk menampilkan dashboard user
    public function index()
    {
        $data['title'] = 'Dashboard User';
        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('dashboard/user_dashboard')
            . view('layouts/footer');
    }

    // Method untuk menampilkan halaman input pasien
    public function inputPasien()
    {
        $data['title'] = 'Input Data Pasien';
        $data['validation'] = \Config\Services::validation();
        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('user/input_pasien')
            . view('layouts/footer');
    }

    // Method untuk memproses data dari form input pasien
    public function savePasien()
    {
        $rules = [
            'patient_name'     => 'required|max_length[100]',
            'ktp_number'       => 'required|exact_length[16]|is_unique[patients.ktp_number]',
            'place_of_birth'   => 'required',
            'date_of_birth'    => 'required|valid_date',
            'address'          => 'required',
            'is_bpjs'          => 'required',
            'purpose_of_visit' => 'required',
            'bpjs_card'        => 'mime_in[bpjs_card,image/jpg,image/jpeg,image/png]|max_size[bpjs_card,2048]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        $pasienModel = new PasienModel();
        $visitModel = new VisitModel();
        $bpjsCardPath = null;

        $bpjsFile = $this->request->getFile('bpjs_card');
        if ($bpjsFile && $bpjsFile->isValid() && !$bpjsFile->hasMoved()) {
            $newName = $bpjsFile->getRandomName();
            $bpjsFile->move(WRITEPATH . 'uploads/bpjs', $newName);
            $bpjsCardPath = 'uploads/bpjs/' . $newName;
        }

        $pasienData = [
            'patient_name'     => $this->request->getPost('patient_name'),
            'ktp_number'       => $this->request->getPost('ktp_number'),
            'place_of_birth'   => $this->request->getPost('place_of_birth'),
            'date_of_birth'    => $this->request->getPost('date_of_birth'),
            'address'          => $this->request->getPost('address'),
            'is_bpjs'          => $this->request->getPost('is_bpjs'),
            'bpjs_card_path'   => $bpjsCardPath,
        ];
        
        $pasienModel->insert($pasienData);
        $patient_id = $pasienModel->insertID();

        $visitData = [
            'patient_id'        => $patient_id,
            'user_id'           => session()->get('id'),
            'purpose_of_visit'  => $this->request->getPost('purpose_of_visit'),
            'created_at'        => date('Y-m-d H:i:s'),
        ];
        
        $visitModel->insert($visitData);

        session()->setFlashdata('success', 'Data pasien dan kunjungan berhasil ditambahkan!');
        return redirect()->to(base_url('dashboard/input-pasien'));
    }

    public function cariPasien()
    {
        $model = new PasienModel();
        $keyword = $this->request->getGet('q');

        if ($keyword) {
            $data['pasiens'] = $model->like('patient_name', $keyword)
                                     ->orLike('ktp_number', $keyword)
                                     ->findAll();
        } else {
            $data['pasiens'] = [];
        }
        
        $data['title'] = 'Cari Pasien';
        $data['keyword'] = $keyword;

        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('user/cari_pasien')
            . view('layouts/footer');
    }

    public function detailPasien($id)
    {
        $pasienModel = new PasienModel();
        $visitModel = new VisitModel();

        $data['pasien'] = $pasienModel->find($id);

        if (!$data['pasien']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        $data['riwayat'] = $visitModel->where('patient_id', $id)->orderBy('created_at', 'DESC')->findAll();

        $data['title'] = 'Detail Pasien';
        $data['validation'] = \Config\Services::validation();

        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('user/detail_pasien')
            . view('layouts/footer');
    }
    
    public function saveRekamMedis($id)
    {
        $visitModel = new VisitModel();

        $rules = [
            'purpose_of_visit' => 'required',
            'diagnosis'        => 'required',
            'actions_taken'    => 'required',
            'next_visit_date'  => 'permit_empty|valid_date'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }
        
        $visitData = [
            'patient_id'        => $id,
            'user_id'           => session()->get('id'),
            'purpose_of_visit'  => $this->request->getPost('purpose_of_visit'),
            'diagnosis'         => $this->request->getPost('diagnosis'),
            'actions_taken'     => $this->request->getPost('actions_taken'),
            'next_visit_date'   => $this->request->getPost('next_visit_date'),
            'created_at'        => date('Y-m-d H:i:s'),
        ];
        
        $visitModel->insert($visitData);
        session()->setFlashdata('success', 'Rekam medis berhasil ditambahkan.');

        return redirect()->to(base_url('dashboard/detail-pasien/' . $id));
    }

    public function laporan()
    {
        $visitModel = new VisitModel();
        $data['title'] = 'Laporan Data Pasien';

        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $builder = $visitModel->builder()
                              ->select('patients.patient_name, patients.ktp_number, visits.created_at, visits.purpose_of_visit')
                              ->join('patients', 'patients.id = visits.patient_id');

        if ($startDate && $endDate) {
            $builder->where('visits.created_at >=', $startDate . ' 00:00:00');
            $builder->where('visits.created_at <=', $endDate . ' 23:59:59');
        }

        $data['laporan'] = $builder->get()->getResultArray();
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;

        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('user/laporan')
            . view('layouts/footer');
    }

    public function exportLaporanPdf()
    {
        $visitModel = new VisitModel();
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $title = 'Laporan Kunjungan';

        $builder = $visitModel->builder()
                              ->select('patients.patient_name, patients.ktp_number, visits.created_at, visits.purpose_of_visit')
                              ->join('patients', 'patients.id = visits.patient_id');

        if ($startDate && $endDate) {
            $builder->where('visits.created_at >=', $startDate . ' 00:00:00');
            $builder->where('visits.created_at <=', $endDate . ' 23:59:59');
            $title .= ' (' . date('d M Y', strtotime($startDate)) . ' - ' . date('d M Y', strtotime($endDate)) . ')';
        }
        
        $data['laporan'] = $builder->get()->getResultArray();
        $data['title'] = $title;
        $html = view('user/laporan_pdf_template', $data);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('laporan-kunjungan.pdf', ['Attachment' => 1]);
    }
    
    public function laporanBpjs()
    {
        $pasienModel = new PasienModel();
        $data['title'] = 'Laporan Pasien BPJS';

        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $builder = $pasienModel->builder()->where('is_bpjs', 1);

        if ($startDate && $endDate) {
            $builder->where('created_at >=', $startDate . ' 00:00:00');
            $builder->where('created_at <=', $endDate . ' 23:59:59');
        }
        
        $data['laporanBpjs'] = $builder->get()->getResultArray();
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;
        
        return view('layouts/header', $data)
            . view('layouts/sidebar')
            . view('user/laporan_bpjs')
            . view('layouts/footer');
    }

    public function exportBpjsPdf()
    {
        $pasienModel = new PasienModel();
        
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $title = 'Laporan Pasien BPJS';

        $builder = $pasienModel->builder()->where('is_bpjs', 1);

        if ($startDate && $endDate) {
            $builder->where('created_at >=', $startDate . ' 00:00:00');
            $builder->where('created_at <=', $endDate . ' 23:59:59');
            $title .= ' (' . date('d M Y', strtotime($startDate)) . ' - ' . date('d M Y', strtotime($endDate)) . ')';
        }

        $data['laporanBpjs'] = $builder->get()->getResultArray();
        $data['title'] = $title;
        
        $html = view('user/laporan_bpjs_pdf_template', $data);
        
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('laporan-pasien-bpjs.pdf', ['Attachment' => 1]);
    }
}