<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class VerifikasiAkunController extends Controller
{
    protected function authorizeAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Anda bukan admin.');
        }
    }

    public function index()
    {
        $this->authorizeAdmin();

        $users = User::where('role', 'user')
            ->where('status', 'nonAktif')
            ->get();

        return view('admin.verifikasi.index', compact('users'));

    }

    public function terima($id)
    {
        $this->authorizeAdmin();

        $user = User::findOrFail($id);
        $user->status = 'aktif';
        $user->save();

        return redirect()->back()->with('success', 'Akun berhasil diaktifkan.');
    }

    public function tolak($id)
    {
        $this->authorizeAdmin();

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Akun berhasil dihapus.');
    }
}
