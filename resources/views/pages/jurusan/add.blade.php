@extends('layouts.master')

@section('title', 'Tambah Data Jurusan')

@section('konten')

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Data Jurusan
                </div>
                <div class="card-body">
                    <form action="/jurusan" method="POST">
                        @csrf
                        {{-- KODE JURUSAN --}}
                        <div class="mb-3">
                            <label for="kode_jurusan" class="form-label">Kode Jurusan</label>
                            <input type="text" class="form-control @error('kode_jurusan') is-invalid @enderror"
                                id="kode_jurusan" name="kode_jurusan" value="{{ old('kode_jurusan') }}" required>
                            @error('kode_fakultas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- NAMA FAKULTAS --}}
                        <div class="mb-3">
                            <label for="nama_jurusan" class="form-label">Nama Jurusan</label>
                            <input type="text" class="form-control @error('nama_jurusan') is-invalid @enderror"
                                id="nama_jurusan" name="nama_jurusan" value="{{ old('nama_jurusan') }}" required>
                            @error('nama_jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- PILIH FAKULTAS --}}
                        <div class="row">
                            <div class="mb-3">
                                <label for="id_fakultas" class="form-label">Fakultas</label>
                                <select class="form-select @error('id_fakultas') is-invalid @enderror" id="id_fakultas"
                                    name="id_fakultas" required>
                                    <option value="">-- Pilih Fakultas --</option>
                                    @foreach ($fakultas as $f)
                                        <option value="{{ $f->id_fakultas }}"
                                            {{ old('id_fakultas') == $f->id_fakultas ? 'selected' : '' }}>
                                            {{ $f->nama_fakultas }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_fakultas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        {{-- NAMA KAPRODI --}}
                        <div class="mb-3">
                            <label for="kaprodi" class="form-label">Kaprodi</label>
                            <input type="text" class="form-control @error('kaprodi') is-invalid @enderror" id="kaprodi"
                                name="kaprodi" value="{{ old('kaprodi') }}" required>
                            @error('kaprodi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mt-4">
                            <a href="/jurusan" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    </div>
@endsection
