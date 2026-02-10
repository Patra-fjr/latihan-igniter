<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class NamaMahasiswa extends BaseController
{
    public function index()
    {
       
        $data = [
    'title' => 'Daftar Mahasiswa',
    'mahasiswa' => [
        ['nama' => 'Putra', 'nim' => '2101001'],
        ['nama' => 'Aufar', 'nim' => '2101002'],
        ['nama' => 'Taufik', 'nim' => '2101003'],
        ['nama' => 'Sarah', 'nim' => '2101004']
    ]
];

        return view('profil', $data); 
    } 
}