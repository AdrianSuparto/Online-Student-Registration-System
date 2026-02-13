@extends('layout.main')
@section('title', 'Status Pendaftaran PMB')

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
                                <h5 class="card-title fw-semibold">Status Pendaftaran PMB</h5>
                                <p class="mb-0 text-muted">Berikut adalah data dan status pendaftaran Anda.</p>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @elseif (session('info'))
                            <div class="alert alert-info">{{ session('info') }}</div>
                        @endif

                        @if ($mahasiswa)
                            <table class="table table-bordered">
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $mahasiswa->nama }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>{{ $mahasiswa->jenis_kelamin }}</td>
                                </tr>
                                <tr>
                                    <th>Tempat & Tanggal Lahir</th>
                                    <td>{{ $mahasiswa->tempat_lahir }},
                                        {{ \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $mahasiswa->alamat }}</td>
                                </tr>
                                <tr>
                                    <th>No. HP</th>
                                    <td>{{ $mahasiswa->no_hp }}</td>
                                </tr>
                                <tr>
                                    <th>Asal Sekolah</th>
                                    <td>{{ $mahasiswa->asal_sekolah }}</td>
                                </tr>
                                <tr>
                                    <th>Jurusan</th>
                                    <td>{{ $mahasiswa->jurusan }}</td>
                                </tr>
                                <tr>
                                    <th>Program Studi Pilihan</th>
                                    <td>{{ $mahasiswa->prodi }}</td>
                                </tr>
                                <tr>
                                    <th>Lampiran</th>
                                    <td>
                                        <a href="{{ asset($mahasiswa->lampiran) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">
                                            Lihat Lampiran
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status Pendaftaran</th>
                                    <td>
                                        @if ($mahasiswa->status === 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                        @elseif ($mahasiswa->status === 'terdaftar')
                                            <span class="badge bg-success">Diterima</span>
                                        @else
                                            <span class="badge bg-danger">Pendaftaran Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        @else
                            <div class="alert alert-info">
                                Anda belum melakukan pendaftaran. <a href="{{ route('pmb.form') }}">Klik di sini untuk
                                    mendaftar</a>.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
