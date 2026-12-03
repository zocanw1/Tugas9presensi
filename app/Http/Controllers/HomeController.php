<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'namaSekolah' => Pengaturan::get('nama_sekolah', 'SMA Negeri 1 Bandung'),
            'alamatSekolah' => Pengaturan::get('alamat_sekolah', '-'),
        ]);
    }
}
