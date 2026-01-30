@extends('layouts.master')

@section('title', 'Tambah Data Fakultas')

@section('konten')

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Data Fakultas
                </div>
                <div class="card-body">
                    <form action="/fakultas" method="POST">
                        @csrf
                        {{-- KODE FAKULTAS --}}
                        <div class="mb-3">
                            <label for="kode_fakultas" class="form-label">Kode Fakultas</label>
                            <input type="text" class="form-control @error('kode_fakultas') is-invalid @enderror"
                                id="kode_fakultas" name="kode_fakultas" value="{{ old('kode_fakultas') }}" required>
                            @error('kode_fakultas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- NAMA FAKULTAS --}}
                        <div class="mb-3">
                            <label for="nama_fakultas" class="form-label">Nama Fakultas</label>
                            <input type="text" class="form-control @error('nama_fakultas') is-invalid @enderror"
                                id="nama_fakultas" name="nama_fakultas" value="{{ old('nama_fakultas') }}" required>
                            @error('nama_fakultas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- DEKAN --}}
                        <div class="row">
                            <div class="mb-3">
                                <label for="dekan" class="form-label">Dekan</label>
                                <input type="text" class="form-control @error('dekan') is-invalid @enderror"
                                    id="dekan" name="dekan" value="{{ old('dekan') }}" required>
                                @error('dekan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="/fakultas" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>


    </div>
@endsection
