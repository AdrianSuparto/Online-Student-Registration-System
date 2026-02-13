@extends('layout.main')
@section('title', 'Formulir Pendaftaran PMB')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-3 pb-4"></div>
        </div>
        <div class="row pt-4">
            <div class="col-12">
                <div class="card w-100">
                    <div class="card-body">
                        <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                            <div class="mb-3 mb-sm-0">
                                <h5 class="card-title fw-semibold">Formulir Pendaftaran PMB</h5>
                                <p class="mb-0 text-muted">Silakan isi data berikut untuk mengajukan pendaftaran mahasiswa
                                    baru.</p>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Terjadi kesalahan!</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('pmb.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control"
                                        placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required autofocus>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Laki-laki"
                                            {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan"
                                            {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" class="form-control"
                                        value="{{ old('tempat_lahir') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control"
                                        value="{{ old('tanggal_lahir') }}" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat') }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="no_hp" class="form-label">Nomor HP/WA</label>
                                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                                    <input type="text" name="asal_sekolah" class="form-control"
                                        value="{{ old('asal_sekolah') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="jurusan" class="form-label">Jurusan</label>
                                    <select name="jurusan" id="jurusan" class="form-control" required>
                                        <option value="" disabled {{ old('jurusan') ? '' : 'selected' }}>-- Pilih
                                            Jurusan --</option>
                                        <option value="IPA" {{ old('jurusan') == 'IPA' ? 'selected' : '' }}>IPA</option>
                                        <option value="IPS" {{ old('jurusan') == 'IPS' ? 'selected' : '' }}>IPS</option>
                                        <option value="SMK Teknik" {{ old('jurusan') == 'SMK Teknik' ? 'selected' : '' }}>
                                            SMK Teknik</option>
                                        <option value="SMK Non Teknik"
                                            {{ old('jurusan') == 'SMK Non Teknik' ? 'selected' : '' }}>SMK Non Teknik
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="prodi" class="form-label">Program Studi Pilihan</label>
                                    <select name="prodi" id="prodi" class="form-control" required>
                                        <option value="" disabled {{ old('prodi') ? '' : 'selected' }}>-- Pilih
                                            Program Studi --</option>
                                        <option value="Akuntansi" {{ old('prodi') == 'Akuntansi' ? 'selected' : '' }}>
                                            Akuntansi</option>
                                        <option value="Arsitektur" {{ old('prodi') == 'Arsitektur' ? 'selected' : '' }}>
                                            Arsitektur</option>
                                        <option value="Bahasa Inggris"
                                            {{ old('prodi') == 'Bahasa Inggris' ? 'selected' : '' }}>Bahasa Inggris
                                        </option>
                                        <option value="Biologi" {{ old('prodi') == 'Biologi' ? 'selected' : '' }}>Biologi
                                        </option>
                                        <option value="Desain Komunikasi Visual"
                                            {{ old('prodi') == 'Desain Komunikasi Visual' ? 'selected' : '' }}>Desain
                                            Komunikasi Visual</option>
                                        <option value="Ekonomi" {{ old('prodi') == 'Ekonomi' ? 'selected' : '' }}>Ekonomi
                                        </option>
                                        <option value="Farmasi" {{ old('prodi') == 'Farmasi' ? 'selected' : '' }}>Farmasi
                                        </option>
                                        <option value="Fisika" {{ old('prodi') == 'Fisika' ? 'selected' : '' }}>Fisika
                                        </option>
                                        <option value="Hubungan Internasional"
                                            {{ old('prodi') == 'Hubungan Internasional' ? 'selected' : '' }}>Hubungan
                                            Internasional</option>
                                        <option value="Ilmu Komputer"
                                            {{ old('prodi') == 'Ilmu Komputer' ? 'selected' : '' }}>Ilmu Komputer</option>
                                        <option value="Ilmu Komunikasi"
                                            {{ old('prodi') == 'Ilmu Komunikasi' ? 'selected' : '' }}>Ilmu Komunikasi
                                        </option>
                                        <option value="Keperawatan" {{ old('prodi') == 'Keperawatan' ? 'selected' : '' }}>
                                            Keperawatan</option>
                                        <option value="Manajemen" {{ old('prodi') == 'Manajemen' ? 'selected' : '' }}>
                                            Manajemen</option>
                                        <option value="Pendidikan Guru Sekolah Dasar"
                                            {{ old('prodi') == 'Pendidikan Guru Sekolah Dasar' ? 'selected' : '' }}>
                                            Pendidikan Guru Sekolah Dasar</option>
                                        <option value="Pendidikan Matematika"
                                            {{ old('prodi') == 'Pendidikan Matematika' ? 'selected' : '' }}>Pendidikan
                                            Matematika</option>
                                        <option value="Sistem Informasi"
                                            {{ old('prodi') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi
                                        </option>
                                        <option value="Teknik Elektro"
                                            {{ old('prodi') == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro
                                        </option>
                                        <option value="Teknik Informatika"
                                            {{ old('prodi') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika
                                        </option>
                                        <option value="Teknik Sipil"
                                            {{ old('prodi') == 'Teknik Sipil' ? 'selected' : '' }}>Teknik Sipil</option>
                                    </select>
                                </div>


                                <div class="col-md-12 mb-4">
                                    <label for="lampiran" class="form-label">Upload Lampiran</label>
                                    <input type="file" name="lampiran" class="form-control" required>
                                    <div class="alert alert-info small mt-2">
                                        <strong>Petunjuk Upload:</strong>
                                        <ul class="mb-1">
                                            <li>Gabungkan semua dokumen pendukung menjadi <strong>satu file PDF</strong>
                                                sebelum diupload</li>
                                            <br>
                                            <li>Dokumen yang diperlukan mungkin termasuk:
                                                <ul style="list-style-type: disc">
                                                    <li>Nilai rapor/transkrip</li>
                                                    <li>Kartu Keluarga (KK)</li>
                                                    <li>KTP/Kartu Pelajar</li>
                                                    <li>Sertifikat pendukung (jika ada)</li>
                                                    <li>Nama file sebaiknya mengikuti format:
                                                        <em>Nama_Lengkap_Lampiran.pdf</em> (Contoh:
                                                        Andi_Santoso_Lampiran.pdf)
                                                    </li>
                                                </ul>
                                            </li><br>
                                            <li>Pastikan file PDF tidak melebihi <strong>2MB</strong></li>

                                        </ul>

                                        <strong class="text-danger">Penting:</strong> Sistem hanya akan menerima
                                        <strong>satu file PDF</strong> saja.
                                    </div>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary px-4">Kirim Pendaftaran</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
