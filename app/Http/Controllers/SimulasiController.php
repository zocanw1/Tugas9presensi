<?php

namespace App\Http\Controllers;

use App\Models\Gerbang;
use App\Models\Siswa;
use Illuminate\View\View;

class SimulasiController extends Controller
{
    public function index(): View
    {
        return view('simulasi.index', [
            'gerbang' => Gerbang::orderBy('nama')->get(),
            'siswa' => Siswa::with('kelas')->orderBy('nama')->get(),
        ]);
    }
}
