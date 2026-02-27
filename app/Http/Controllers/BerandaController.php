<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
     public function index()
    {
        return view('welcome', [
        'judul' => 'Selamat Datang di Les Laravel',
        'hari' => 'Hari ke-7',
        'nama' => 'Azhar'
    ]);
    }
}
