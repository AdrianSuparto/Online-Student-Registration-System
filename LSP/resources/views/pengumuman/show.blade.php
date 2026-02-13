@extends('layout.main')
@section('title', $pengumuman->judul)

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
                            <h5 class="card-title fw-semibold">{{ $pengumuman->judul }}</h5>
                            <p class="mb-0 text-muted">Diposting pada {{ $pengumuman->created_at->format('d M Y') }}</p>
                        </div>

                        <div class="mb-4">
                            {!! nl2br(e($pengumuman->isi)) !!}
                        </div>

                        @if ($pengumuman->lampiran)
                            <div class="mb-4">
                                <label class="form-label fw-medium">Lampiran:</label><br>


                                {{-- Preview jika PDF atau Gambar --}}
                                @php
                                    $extension = pathinfo($pengumuman->lampiran, PATHINFO_EXTENSION);
                                    $filePath = asset($pengumuman->lampiran);
                                @endphp

                                @if (in_array(strtolower($extension), ['pdf']))
                                    <iframe src="{{ $filePath }}" width="100%" height="500px"
                                        style="border: 1px solid #ccc;"></iframe>
                                @elseif (in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']))
                                    <img src="{{ $filePath }}" alt="Lampiran" class="img-fluid rounded shadow">
                                @else
                                    <p class="text-muted">Preview tidak tersedia untuk tipe file ini.</p>
                                @endif
                            </div>
                        @endif

                        <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary px-4">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
