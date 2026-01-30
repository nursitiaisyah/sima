@extends('layouts.master')

@section('title', 'Edit Data KRS')

@section('konten')
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i>
                    Edit Data KRS
                </div>
                <div class="card-body">
                    {{-- Action diarahkan ke update dengan ID krs --}}
                    <form action="{{ route('krs.update', $krs->id_krs) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- WAJIB: Untuk proses update di Laravel --}}

                        {{-- SELECT MAHASISWA --}}
                        <div class="mb-3">
                            <label for="id_mhs" class="form-label">Mahasiswa</label>
                            <select class="form-select @error('id_mhs') is-invalid @enderror" id="id_mhs" name="id_mhs"
                                required>
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach ($mahasiswa as $m)
                                    <option value="{{ $m->id_mhs }}"
                                        {{ old('id_mhs', $krs->id_mhs) == $m->id_mhs ? 'selected' : '' }}>
                                        {{ $m->nim }} - {{ $m->nama_mhs }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_mhs')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SELECT MATA KULIAH & DOSEN --}}
                        <div class="mb-3">
                            <label for="id_pengampu" class="form-label">Mata Kuliah & Dosen</label>
                            <select class="form-select @error('id_pengampu') is-invalid @enderror" id="id_pengampu"
                                name="id_pengampu" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($pengampu as $p)
                                    <option value="{{ $p->id_pengampu }}"
                                        {{ old('id_pengampu', $krs->id_pengampu) == $p->id_pengampu ? 'selected' : '' }}>
                                        {{ $p->matakuliah->nama_mk }} ({{ $p->dosen->nama_dosen }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_pengampu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- STATUS KRS --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status KRS</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status"
                                required>
                                @foreach (['Aktif', 'Drop', 'Withdraw', 'Selesai'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status', $krs->status) == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <a href="/krs" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
