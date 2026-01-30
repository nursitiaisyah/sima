@extends('layouts.master')

@section('title', 'Edit Data Pengampu')

@section('konten')
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i>
                    Edit Plotting Pengampu Dosen
                </div>
                <div class="card-body">
                    <form action="{{ route('pengampu.update', $pengampu->id_pengampu) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- SELECT DOSEN --}}
                        <div class="mb-3">
                            <label for="id_dosen" class="form-label">Dosen Pengampu</label>
                            <select class="form-select @error('id_dosen') is-invalid @enderror" id="id_dosen"
                                name="id_dosen" required>
                                <option value="">-- Pilih Dosen --</option>
                                @foreach ($dosen as $d)
                                    <option value="{{ $d->id_dosen }}"
                                        {{ old('id_dosen', $pengampu->id_dosen) == $d->id_dosen ? 'selected' : '' }}>
                                        {{ $d->nama_dosen }} (NIDN: {{ $d->nidn }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_dosen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SELECT MATA KULIAH --}}
                        <div class="mb-3">
                            <label for="id_matakuliah" class="form-label">Mata Kuliah</label>
                            <select class="form-select @error('id_matakuliah') is-invalid @enderror" id="id_matakuliah"
                                name="id_matakuliah" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($matakuliah as $mk)
                                    <option value="{{ $mk->id_matakuliah }}"
                                        {{ old('id_matakuliah', $pengampu->id_matakuliah) == $mk->id_matakuliah ? 'selected' : '' }}>
                                        {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                                    </option>
                                @endforeach
                            </select>
                            @error('id_matakuliah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SELECT TAHUN AKADEMIK --}}
                        <div class="mb-3">
                            <label for="id_ta" class="form-label">Tahun Akademik</label>
                            <select class="form-select @error('id_ta') is-invalid @enderror" id="id_ta" name="id_ta"
                                required>
                                <option value="">-- Pilih Tahun Akademik --</option>
                                @foreach ($tahunAkademik as $ta)
                                    <option value="{{ $ta->id_ta }}"
                                        {{ old('id_ta', $pengampu->id_ta) == $ta->id_ta ? 'selected' : '' }}>
                                        {{ $ta->tahun }} - {{ $ta->semester }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_ta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- INPUT KELAS --}}
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas</label>
                            <input type="text" class="form-control @error('kelas') is-invalid @enderror" id="kelas"
                                name="kelas" value="{{ old('kelas', $pengampu->kelas) }}" placeholder="Contoh: TI-A"
                                required>
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <a href="/pengampu" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
