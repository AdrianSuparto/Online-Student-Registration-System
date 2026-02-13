@extends('layout.main')
@section('title', 'Edit Pengumuman')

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
                        <div class="mb-4">
                            <h5 class="card-title fw-semibold">Edit Pengumuman</h5>
                            <p class="mb-0 text-muted">Perbarui informasi pengumuman di bawah ini.</p>
                        </div>

                        <form action="{{ route('pengumuman.update', $pengumuman->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-medium">Judul</label>
                                <input type="text" name="judul"
                                    class="form-control @error('judul') is-invalid @enderror"
                                    value="{{ old('judul', $pengumuman->judul) }}" required>
                                @error('judul')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Isi</label>
                                <textarea name="isi" rows="6" class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi', $pengumuman->isi) }}</textarea>
                                @error('isi')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Lampiran</label><br>
                                @if ($pengumuman->lampiran)
                                    <a href="{{ asset($pengumuman->lampiran) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary mb-2">
                                        <i class="ti ti-eye"></i> Lihat Lampiran Lama
                                    </a><br>
                                @endif
                                <input type="file" name="lampiran"
                                    class="form-control mt-2 @error('lampiran') is-invalid @enderror">
                                @error('lampiran')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Status</label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="draft"
                                        {{ old('status', $pengumuman->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published"
                                        {{ old('status', $pengumuman->status) == 'published' ? 'selected' : '' }}>Published
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success px-4">
                                    Update
                                </button>
                                <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary px-4">
                                    Kembali
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
