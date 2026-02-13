@extends('layout.main')
@section('title', 'Verifikasi Akun Pengguna')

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
                                <h5 class="card-title fw-semibold">Verifikasi Akun Pengguna</h5>
                                <p class="mb-0 text-muted">Daftar akun pendaftar yang menunggu verifikasi admin</p>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover shadow-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="text-align: center; font-weight: bold;">Nama</th>
                                        <th style="text-align: center; font-weight: bold;">Email</th>
                                        <th style="text-align: center; font-weight: bold; width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $user)
                                        <tr>
                                            <td style="text-align: center;">{{ $user->name }}</td>
                                            <td style="text-align: center;">{{ $user->email }}</td>
                                            <td style="text-align: center;">
                                                <form method="POST"
                                                    action="{{ route('admin.verifikasi.terima', $user->id) }}"
                                                    style="display: inline-block; margin-right: 5px;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm px-3"
                                                        style="min-width: 90px;">Terima</button>
                                                </form>

                                                <form method="POST"
                                                    action="{{ route('admin.verifikasi.tolak', $user->id) }}"
                                                    style="display: inline-block;" class="d-inline show_confirm"
                                                    data-nama="{{ $user->name }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm px-3"
                                                        style="min-width: 90px;">Tolak</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Tidak ada akun yang menunggu verifikasi.
                                            </td>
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
