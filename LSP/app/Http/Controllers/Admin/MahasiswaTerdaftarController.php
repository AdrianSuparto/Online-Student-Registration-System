<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaTerdaftarController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::where('status', 'terdaftar')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.mahasiswa-terdaftar.index', compact('mahasiswas'));
    }
}
