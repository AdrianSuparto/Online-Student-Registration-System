<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class VerifikasiPendaftaranController extends Controller
{
    protected function authorizeAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Anda bukan admin.');
        }
    }
    // Menampilkan semua mahasiswa dengan status 'pending'
    public function index()
    {
        $this->authorizeAdmin();
        $mahasiswas = Mahasiswa::where('status', 'pending')->get();
        return view('admin.verifikasipmb.index', compact('mahasiswas'));
    }

    // Memproses verifikasi (setujui atau tolak)
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();
        $request->validate([
            'status' => 'required|in:terdaftar,ditolak',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->status = $request->status;
        $mahasiswa->save();

        return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
