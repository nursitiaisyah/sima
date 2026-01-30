@extends('layouts.master')

@section('title', 'Edit Data Matakuliah')

@section('konten')

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i>
                    Edit Data Matakuliah
                </div>
                <div class="card-body">
                    <form action="/matakuliah/{{ $matakuliah->id_matakuliah }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- KODE MATA KULIAH --}}
                        <div class="mb-3">
                            <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                            <input type="text" class="form-control @error('kode_mk') is-invalid @enderror" id="kode_mk"
                                name="kode_mk" value="{{ old('kode_mk', $matakuliah->kode_mk) }}" required>
                            @error('kode_mk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NAMA MATA KULIAH --}}
                        <div class="mb-3">
                            <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                            <input type="text" class="form-control @error('nama_mk') is-invalid @enderror" id="nama_mk"
                                name="nama_mk" value="{{ old('nama_mk', $matakuliah->nama_mk) }}" required>
                            @error('nama_mk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SKS --}}
                        <div class="mb-3">
                            <label for="sks" class="form-label">SKS</label>
                            <input type="number" class="form-control @error('sks') is-invalid @enderror" id="sks"
                                name="sks" value="{{ old('sks', $matakuliah->sks) }}" required>
                            @error('sks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SEMESTER --}}
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="number" class="form-control @error('semester') is-invalid @enderror"
                                id="semester" name="semester" value="{{ old('semester', $matakuliah->semester) }}"
                                required>
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- DROPDOWN JURUSAN --}}
                        <div class="mb-3">
                            <label for="id_jurusan" class="form-label">Jurusan</label>
                            <select class="form-select @error('id_jurusan') is-invalid @enderror" id="id_jurusan"
                                name="id_jurusan" required>
                                <option value="">-- Pilih Jurusan --</option>
                                @foreach ($jurusan as $f)
                                    <option value="{{ $f->id_jurusan }}"
                                        {{ old('id_jurusan', $matakuliah->id_jurusan) == $f->id_jurusan ? 'selected' : '' }}>
                                        {{ $f->nama_jurusan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <a href="/matakuliah" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
