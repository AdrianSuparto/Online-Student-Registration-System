@extends('layout.main')
@section('title', 'Daftar Pengumuman')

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
                                <h5 class="card-title fw-semibold">Informasi Seputar PMB</h5>
                                <p class="mb-0 text-muted">Informasi terbaru mengenai Penerimaan Mahasiswa Baru</p>
                            </div>
                            @can('create', App\Models\Pengumuman::class)
                                <a href="{{ route('pengumuman.create') }}" class="btn btn-primary">
                                    <i class="ti ti-plus"></i> Tambah Pengumuman
                                </a>
                            @endcan
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover shadow-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center fw-bold">Judul</th>
                                        @can('lihatStatus', App\Models\Pengumuman::class)
                                            <th class="text-center fw-bold">Status</th>
                                        @endcan
                                        <th class="text-center fw-bold">Tanggal Dibuat</th>
                                        @can('lihatPembuat', App\Models\Pengumuman::class)
                                            <th class="text-center fw-bold">Dibuat Oleh</th>
                                        @endcan
                                        <th class="text-center fw-bold" style="width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pengumumans as $item)
                                        <tr>
                                            <td class="text-center">{{ $item->judul }}</td>
                                            @can('lihatStatus', App\Models\Pengumuman::class)
                                                <td class="text-center">
                                                    <span
                                                        class="badge bg-{{ $item->status === 'published' ? 'success' : 'secondary' }}">
                                                        {{ ucfirst($item->status) }}
                                                    </span>
                                                </td>
                                            @endcan
                                            <td class="text-center">{{ $item->created_at->format('d M Y') }}</td>
                                            @can('lihatPembuat', App\Models\Pengumuman::class)
                                                <td class="text-center">{{ $item->user->name ?? '-' }}</td>
                                            @endcan
                                            <td class="text-center">
                                                <div class="d-inline-flex gap-1">
                                                    @can('view', $item)
                                                        <a href="{{ route('pengumuman.show', $item->id) }}"
                                                            class="btn btn-sm btn-info px-3">Detail</a>
                                                    @endcan

                                                    @can('update', $item)
                                                        <a href="{{ route('pengumuman.edit', $item->id) }}"
                                                            class="btn btn-sm btn-warning px-3">Edit</a>
                                                    @endcan

                                                    @can('delete', $item)
                                                        <form action="{{ route('pengumuman.destroy', $item->id) }}"
                                                            method="POST" class="d-inline show_confirm"
                                                            data-nama="{{ $item->judul }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-danger px-3">Hapus</button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada pengumuman.</td>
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
