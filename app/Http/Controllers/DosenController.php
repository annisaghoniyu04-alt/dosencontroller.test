<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    // Method untuk menampilkan teks "Data Dosen"
    public function index()
    {
        $data = [
        'nama' => 'Budi',
        'nim'  => '2023001'
    ];

        return view('dosen.index', $data);
    }
}