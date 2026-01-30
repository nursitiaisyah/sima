@extends('layouts.master')

@section('title', 'Tambah Data Dosen')

@section('konten')
    <div class="row">
        <div class="col-md-10"> {{-- Diperlebar sedikit agar lebih lega --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Data Dosen
                </div>
                <div class="card-body">
                    <form action="/dosen" method="POST">
                        @csrf

                        <div class="row">
                            {{-- NIDN --}}
                            <div class="col-md-6 mb-3">
                                <label for="nidn" class="form-label">NIDN</label>
                                <input type="text" class="form-control @error('nidn') is-invalid @enderror"
                                    id="nidn" name="nidn" value="{{ old('nidn') }}" required>
                                @error('nidn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NAMA DOSEN --}}
                            <div class="col-md-6 mb-3">
                                <label for="nama_dosen" class="form-label">Nama Dosen</label>
                                <input type="text" class="form-control @error('nama_dosen') is-invalid @enderror"
                                    id="nama_dosen" name="nama_dosen" value="{{ old('nama_dosen') }}" required>
                                @error('nama_dosen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- JENIS KELAMIN --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block">Jenis Kelamin</label>
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="L"
                                        value="L" {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="L">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="P"
                                        value="P" {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="P">Perempuan</label>
                                </div>
                                @error('jenis_kelamin')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NO TELEPON --}}
                            <div class="col-md-6 mb-3">
                                <label for="no_tlp" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control @error('no_tlp') is-invalid @enderror"
                                    id="no_tlp" name="no_tlp" value="{{ old('no_tlp') }}" required>
                                @error('no_tlp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- EMAIL --}}
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                {{-- Diganti dari textarea ke input email agar lebih tepat --}}
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- JURUSAN --}}
                            <div class="col-md-6 mb-3">
                                <label for="id_jurusan" class="form-label">Jurusan</label>
                                <select class="form-select @error('id_jurusan') is-invalid @enderror" id="id_jurusan"
                                    name="id_jurusan" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    @foreach ($jurusan as $j)
                                        <option value="{{ $j->id_jurusan }}"
                                            {{ old('id_jurusan') == $j->id_jurusan ? 'selected' : '' }}>
                                            {{ $j->nama_jurusan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_jurusan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="/dosen" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div> {{-- Akhir Card Body --}}
            </div>
        </div>
    </div>
@endsection
