<?php

namespace App\Controllers;

class Mahasiswa extends BaseController
{
    // Method untuk menampilkan halaman home (list mahasiswa)
    public function index()
    {
        // Ambil data dari session
        $session = session();
        $mahasiswaData = $session->get('mahasiswa') ?? [];

        $data = [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => $mahasiswaData
        ];

        return view('mahasiswa/index', $data);
    }

    // Method untuk menampilkan halaman form create
    public function create()
    {
        $data = [
            'title' => 'Tambah Data Mahasiswa'
        ];

        return view('mahasiswa/create', $data);
    }

    // Method untuk proses simpan data
    public function store()
    {
        // Validasi input
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'nama' => 'required|min_length[3]',
            'nim' => 'required|numeric|min_length[5]',
            'kelas' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            // Jika validasi gagal, kembali ke form dengan error
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Ambil data dari form
        $nama = $this->request->getPost('nama');
        $nim = $this->request->getPost('nim');
        $kelas = $this->request->getPost('kelas');

        // Simpan ke session (untuk sementara, nanti bisa ganti ke database)
        $session = session();
        $mahasiswaData = $session->get('mahasiswa') ?? [];

        // Tambah data baru
        $mahasiswaData[] = [
            'nama' => $nama,
            'nim' => $nim,
            'kelas' => $kelas,
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Simpan kembali ke session
        $session->set('mahasiswa', $mahasiswaData);

        // Redirect ke halaman home dengan pesan sukses
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }
}