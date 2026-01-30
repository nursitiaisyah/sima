@extends('layouts.master')

@section('title', 'Edit Data Mahasiswa')

@section('konten')

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i>
                    Edit Data Mahasiswa
                </div>
                <div class="card-body">
                    <!-- Action diupdate menggunakan $fakultas->id_mhs agar sesuai dengan primary key tabel -->
                    <form action="/mahasiswa/{{ $mahasiswa->id_mhs }}" method="POST">
                        @csrf
                        @method('PUT')
                        {{-- NIM --}}
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim"
                                name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required>
                            @error('nim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- NAMA MAHASISWA --}}
                        <div class="mb-3">
                            <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control @error('nama_mhs') is-invalid @enderror"
                                id="nama_mhs" name="nama_mhs" value="{{ old('nama_mhs', $mahasiswa->nama_mhs) }}" required>
                            @error('nama_mhs')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TANGGAL LAHIR --}}
                        <div class="mb-3">
                            <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control @error('tgl_lahir') is-invalid @enderror"
                                id="tgl_lahir" name="tgl_lahir" {{-- Gunakan variabel $mahasiswa jika di form Edit --}}
                                value="{{ old('tgl_lahir', $mahasiswa->tgl_lahir ?? '') }}" required>
                            @error('tgl_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- JENIS KELAMIN --}}
                        <div class="mb-3">
                            <label class="form-label d-block">Jenis Kelamin</label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio"
                                    name="jenis_kelamin" id="L" value="L"
                                    {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') == 'L' ? 'checked' : '' }}
                                    required>
                                <label class="form-check-label" for="L">Laki-laki</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio"
                                    name="jenis_kelamin" id="P" value="P"
                                    {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') == 'P' ? 'checked' : '' }}
                                    required>
                                <label class="form-check-label" for="P">Perempuan</label>
                            </div>

                            @error('jenis_kelamin')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NO TELP --}}
                        <div class="mb-3">
                            <label for="no_tlp" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control @error('no_tlp') is-invalid @enderror" id="no_tlp"
                                name="no_tlp" value="{{ old('no_tlp', $mahasiswa->no_tlp) }}" required>
                            @error('no_tlp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ALAMAT --}}
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control @error('alamat') is-invalid @enderror" id="alamat"
                                name="alamat" value="{{ old('alamat', $mahasiswa->alamat) }}" required>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ANGKATAN MENGGUNAKAN DROPDOWN --}}
                        <div class="mb-3">
                            <label for="angkatan" class="form-label">Angkatan</label>
                            <select class="form-select @error('angkatan') is-invalid @enderror" id="angkatan"
                                name="angkatan" required>
                                <option value="">-- Pilih Angkatan --</option>
                                @for ($tahun = date('Y'); $tahun >= 2015; $tahun--)
                                    <option value="{{ $tahun }}" {{ old('angkatan') == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endfor
                            </select>
                            @error('angkatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- STATUS MAHASISWA --}}
                        <div class="mb-3">
                            <label for="status_mhs" class="form-label">Status Mahasiswa</label>
                            <select class="form-control @error('status_mhs') is-invalid @enderror" id="status_mhs"
                                name="status_mhs" required>
                                @foreach (['Aktif', 'Cuti', 'Lulus', 'Drop Out'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status_mhs', $mahasiswa->status_mhs ?? '') == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status_mhs')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- BAGIAN DROPDOWN JURUSAN --}}
                        <div class="mb-3">
                            <label for="id_jurusan" class="form-label">Jurusan</label>
                            <select class="form-select @error('id_jurusan') is-invalid @enderror" id="id_jurusan"
                                name="id_jurusan" required>
                                <option value="">-- Pilih Jurusan --</option>
                                @foreach ($jurusan as $f)
                                    <option value="{{ $f->id_jurusan }}"
                                        {{ old('id_jurusan', $mahasiswa->id_jurusan) == $f->id_jurusan ? 'selected' : '' }}>
                                        {{ $f->nama_jurusan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mt-4">
                            <a href="/mahasiswa" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
