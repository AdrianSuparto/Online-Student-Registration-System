@extends('layout.main')
@section('title', 'Mahasiswa Terdaftar')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-3 pb-4">
            </div>
        </div>
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Mahasiswa Terdaftar</h4>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Daftar Mahasiswa yang Sudah Terdaftar</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Asal Sekolah</th>
                                            <th>Program Studi</th>
                                            <th>Tanggal Pendaftaran</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($mahasiswas as $index => $mahasiswa)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                <td>{{ $mahasiswa->jenis_kelamin }}</td>
                                                <td>{{ $mahasiswa->asal_sekolah }}</td>
                                                <td>{{ $mahasiswa->prodi }}</td>
                                                <td>{{ $mahasiswa->created_at->format('d M Y') }}</td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
