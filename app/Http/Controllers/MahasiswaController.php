<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            [
                'nim'      => '230101001',
                'nama'     => 'Arif Billah',
                'prodi'    => 'Teknik Informatika',
                'sks'      => 20,
                'ipk'      => 3.80,
                'status'   => 'Aktif',
                'kategori' => 'Mahasiswa Berprestasi'
            ],
            [
                'nim'      => '230101002',
                'nama'     => 'Budi Santoso',
                'prodi'    => 'Sistem Informasi',
                'sks'      => 18,
                'ipk'      => 3.45,
                'status'   => 'Aktif',
                'kategori' => 'Reguler'
            ]
        ];

        return view('index', compact('mahasiswa'));
    }
}
