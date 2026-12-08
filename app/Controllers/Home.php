<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('dashboard');
    }

    public function profil(): string
    {
        $data = [
            'nama'  => 'Candra Abdul Aziz',
            'nim'   => '0026',
            'kelas' => '3P51',
            'prodi' => 'Sistem Informasi',
        ];

        return view('profil', $data);
    }
}