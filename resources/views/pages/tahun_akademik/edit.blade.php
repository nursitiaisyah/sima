@extends('layouts.master')

@section('title', 'Edit Tahun Akademik')

@section('konten')
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i>
                    Edit Data Tahun Akademik
                </div>
                <div class="card-body">
                    {{-- Form action diarahkan ke update dengan method PUT --}}
                    <form action="/tahun_akademik/{{ $tahunAkademik->id_ta }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- TAHUN --}}
                        <div class="mb-3">
                            <label for="tahun" class="form-label">Tahun (Contoh: 2025/2026)</label>
                            <input type="text" class="form-control @error('tahun') is-invalid @enderror" id="tahun"
                                name="tahun" value="{{ old('tahun', $tahunAkademik->tahun) }}" required>
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SEMESTER --}}
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <select class="form-select @error('semester') is-invalid @enderror" id="semester"
                                name="semester" required>
                                <option value="Ganjil"
                                    {{ old('semester', $tahunAkademik->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil
                                </option>
                                <option value="Genap"
                                    {{ old('semester', $tahunAkademik->semester) == 'Genap' ? 'selected' : '' }}>Genap
                                </option>
                            </select>
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- STATUS --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status"
                                required>
                                <option value="Aktif"
                                    {{ old('status', $tahunAkademik->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif"
                                    {{ old('status', $tahunAkademik->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif
                                </option>
                                <option value="Tutup"
                                    {{ old('status', $tahunAkademik->status) == 'Tutup' ? 'selected' : '' }}>Tutup</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            {{-- TANGGAL MULAI --}}
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                    id="tanggal_mulai" name="tanggal_mulai"
                                    value="{{ old('tanggal_mulai', $tahunAkademik->tanggal_mulai) }}">
                                @error('tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- TANGGAL SELESAI --}}
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                    id="tanggal_selesai" name="tanggal_selesai"
                                    value="{{ old('tanggal_selesai', $tahunAkademik->tanggal_selesai) }}">
                                @error('tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="/tahun_akademik" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
