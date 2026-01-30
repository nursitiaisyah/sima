@extends('layouts.master')

@section('title', 'Edit Data Dosen')

@section('konten')

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i>
                    Edit Data Dosen
                </div>
                <div class="card-body">
                    <form action="/dosen/{{ $dosen->id_dosen }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- NIDN --}}
                        <div class="mb-3">
                            <label for="nidn" class="form-label">NIDN</label>
                            <input type="text" class="form-control @error('nidn') is-invalid @enderror" id="nidn"
                                name="nidn" value="{{ old('nidn', $dosen->nidn) }}" required>
                            @error('nidn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NAMA DOSEN --}}
                        <div class="mb-3">
                            <label for="nama_dosen" class="form-label">Nama Dosen</label>
                            <input type="text" class="form-control @error('nama_dosen') is-invalid @enderror"
                                id="nama_dosen" name="nama_dosen" value="{{ old('nama_dosen', $dosen->nama_dosen) }}"
                                required>
                            @error('nama_dosen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- JENIS KELAMIN --}}
                        <div class="mb-3">
                            <label class="form-label d-block">Jenis Kelamin</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio"
                                    name="jenis_kelamin" id="L" value="L"
                                    {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'L' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="L">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio"
                                    name="jenis_kelamin" id="P" value="P"
                                    {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'P' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="P">Perempuan</label>
                            </div>
                            {{-- Pesan error khusus radio button --}}
                            @error('jenis_kelamin')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NO TELP & EMAIL (Dibuat berdampingan dengan Grid) --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="no_tlp" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control @error('no_tlp') is-invalid @enderror"
                                    id="no_tlp" name="no_tlp" value="{{ old('no_tlp', $dosen->no_tlp) }}" required>
                                @error('no_tlp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email', $dosen->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- JURUSAN --}}
                        <div class="mb-3">
                            <label for="id_jurusan" class="form-label">Jurusan</label>
                            <select class="form-select @error('id_jurusan') is-invalid @enderror" id="id_jurusan"
                                name="id_jurusan" required>
                                <option value="">-- Pilih Jurusan --</option>
                                @foreach ($jurusan as $f)
                                    <option value="{{ $f->id_jurusan }}"
                                        {{ old('id_jurusan', $dosen->id_jurusan) == $f->id_jurusan ? 'selected' : '' }}>
                                        {{ $f->nama_jurusan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <a href="/dosen" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
