<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PMBController extends Controller
{
    /**
     * Tampilkan form pendaftaran jika belum mendaftar.
     */
    public function create()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();

        if ($mahasiswa) {
            return redirect()->route('user.status')->with('info', 'Anda sudah melakukan pendaftaran.');
        }

        return view('pmb.create');
    }

    /**
     * Simpan data pendaftaran mahasiswa.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string|max:500',
            'no_hp' => ['required', 'string', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,9}$/'],
            'asal_sekolah' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'lampiran' => 'required|file|mimes:pdf|max:2048',
        ]);

        // Pastikan folder public/lampiran ada sebelum move
        if (!file_exists(public_path('lampiran'))) {
            mkdir(public_path('lampiran'), 0755, true);
        }

        // Upload file lampiran ke folder public/lampiran
        $file = $request->file('lampiran');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('lampiran'), $fileName);
        $filePath = 'lampiran/' . $fileName;


        // Simpan ke database
        Mahasiswa::create([
            'id' => Str::uuid(),
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'asal_sekolah' => $request->asal_sekolah,
            'jurusan' => $request->jurusan,
            'prodi' => $request->prodi,
            'lampiran' => $filePath,
            'status' => 'pending',
        ]);

        return redirect()->route('user.status')->with('success', 'Pendaftaran berhasil. Tunggu verifikasi admin.');
    }

    /**
     * Halaman status pendaftaran mahasiswa.
     */
    public function status()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();

        return view('pmb.status', compact('mahasiswa'));
    }
}
