<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PengumumanController extends Controller
{
    protected function authorizeAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Anda bukan admin.');
        }
    }

    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Jika admin, tampilkan semua pengumuman beserta relasi user
        if (Auth::user()->role === 'admin') {
            $pengumumans = Pengumuman::with('user')->latest()->get();
        } else {
            // Jika user biasa, hanya tampilkan yang published
            $pengumumans = Pengumuman::with('user')
                ->where('status', 'published')
                ->latest()
                ->get();
        }

        return view('pengumuman.index', compact('pengumumans'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdmin();
        return view('pengumuman.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $filePath = null;

        if ($request->hasFile('lampiran')) {
            if (!file_exists(public_path('lampiran_pengumuman'))) {
                mkdir(public_path('lampiran_pengumuman'), 0755, true);
            }

            $file = $request->file('lampiran');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('lampiran_pengumuman'), $fileName);
            $filePath = 'lampiran_pengumuman/' . $fileName;
        }

        Pengumuman::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'lampiran' => $filePath,
            'status' => $request->status,
            'user_id' => Auth::id(), // ← ini yang benar
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Pengumuman $pengumuman)
    {
        // Gunakan policy untuk authorize
        $this->authorize('view', $pengumuman);

        return view('pengumuman.show', compact('pengumuman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('lampiran')) {
            if ($pengumuman->lampiran && file_exists(public_path($pengumuman->lampiran))) {
                unlink(public_path($pengumuman->lampiran));
            }

            if (!file_exists(public_path('lampiran_pengumuman'))) {
                mkdir(public_path('lampiran_pengumuman'), 0755, true);
            }

            $file = $request->file('lampiran');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('lampiran_pengumuman'), $fileName);
            $pengumuman->lampiran = 'lampiran_pengumuman/' . $fileName;
        }

        $pengumuman->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status' => $request->status,
            'user_id' => Auth::id(), // ← pembuat update
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        if ($pengumuman->lampiran && file_exists(public_path($pengumuman->lampiran))) {
            unlink(public_path($pengumuman->lampiran));
        }

        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
