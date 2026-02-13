@extends('layout.main')
@section('title', 'Verifikasi Pendaftaran Mahasiswa')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-3 pb-4">
            </div>
        </div>
        <div class="row pt-4">
            <div class="col-12">
                <div class="card w-100">
                    <div class="card-body">
                        <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                            <div class="mb-3 mb-sm-0">
                                <h5 class="card-title fw-semibold">Verifikasi Pendaftaran Mahasiswa</h5>
                                <p class="mb-0 text-muted">Daftar pendaftar yang menunggu verifikasi admin</p>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover shadow-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center fw-bold">Nama Mahasiswa</th>
                                        <th class="text-center fw-bold">Nama Pengguna</th>
                                        <th class="text-center fw-bold">Email</th>
                                        <th class="text-center fw-bold">Jenis Kelamin</th>
                                        <th class="text-center fw-bold">Tempat & Tanggal Lahir</th>
                                        <th class="text-center fw-bold">Alamat</th>
                                        <th class="text-center fw-bold">No. HP</th>
                                        <th class="text-center fw-bold">Asal Sekolah</th>
                                        <th class="text-center fw-bold">Jurusan</th>
                                        <th class="text-center fw-bold">Prodi</th>
                                        <th class="text-center fw-bold">Lampiran</th>
                                        <th class="text-center fw-bold">Status</th>
                                        <th class="text-center fw-bold" style="width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($mahasiswas as $mhs)
                                        <tr>
                                            <td class="text-center">{{ $mhs->nama }}</td>
                                            <td class="text-center">{{ $mhs->user->name ?? '-' }}</td>
                                            <td class="text-center">{{ $mhs->user->email ?? '-' }}</td>
                                            <td class="text-center">{{ $mhs->jenis_kelamin }}</td>
                                            <td class="text-center">{{ $mhs->tempat_lahir }},
                                                {{ \Carbon\Carbon::parse($mhs->tanggal_lahir)->format('d M Y') }}</td>
                                            <td class="text-center">{{ $mhs->alamat }}</td>
                                            <td class="text-center">{{ $mhs->no_hp }}</td>
                                            <td class="text-center">{{ $mhs->asal_sekolah }}</td>
                                            <td class="text-center">{{ $mhs->jurusan }}</td>
                                            <td class="text-center">{{ $mhs->prodi }}</td>
                                            <td class="text-center">
                                                @if ($mhs->lampiran)
                                                    <a href="{{ asset($mhs->lampiran) }}" target="_blank"
                                                        class="btn btn-sm btn-outline-primary">
                                                        Lihat
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($mhs->status === 'pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @elseif ($mhs->status === 'terdaftar')
                                                    <span class="badge bg-success">Diterima</span>
                                                @elseif ($mhs->status === 'ditolak')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span class="badge bg-secondary">Tidak Dikenal</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-inline-flex gap-1">
                                                    {{-- Tombol TERIMA --}}
                                                    <form method="POST"
                                                        action="{{ route('admin.verifikasipmb.update', $mhs->id) }}"
                                                        class="show_confirm_terima" data-nama="{{ $mhs->nama }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="terdaftar">
                                                        <button type="submit" class="btn btn-success btn-sm px-3">
                                                            Terima
                                                        </button>
                                                    </form>


                                                    {{-- Tombol TOLAK --}}
                                                    <form method="POST"
                                                        action="{{ route('admin.verifikasipmb.update', $mhs->id) }}"
                                                        class="show_confirm" data-nama="{{ $mhs->nama }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="ditolak">
                                                        <button type="submit" class="btn btn-danger btn-sm px-3">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="13" class="text-center">Tidak ada pendaftaran yang menunggu
                                                verifikasi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
